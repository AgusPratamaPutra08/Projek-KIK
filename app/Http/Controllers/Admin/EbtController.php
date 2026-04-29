<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EbtModels;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class EbtController extends Controller
{
    public function index(Request $request)
    {
        $query = EbtModels::query();

        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function($q) use ($keyword) {
                $q->where('judul', 'like', "%$keyword%")
                  ->orWhere('daerah_asal', 'like', "%$keyword%")
                  ->orWhere('status', 'like', "%$keyword%")
                  ->orWhere('komunitas_asal', 'like', "%$keyword%")
                ;
            });
        }

        $ebts = $query->orderByDesc('created_at')->paginate(1000000);
        $statusOptions = EbtModels::getStatusOptions();
        return view('admin.ebt.index', compact('ebts', 'statusOptions'));
    }

    public function create()
    {
        $statusOptions = EbtModels::getStatusOptions();
        return view('admin.ebt.create', compact('statusOptions'));
    }

    public function store(Request $request)
    {
        try {
            // Validate the request
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'required|string',
                'isi' => 'required|string',
                'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                'status' => 'nullable|in:Telah Divalidasi,Telah Diperbaiki,Permohonan Baru,Proses Perbaikan,Ditolak,Belum Divalidasi,Perbaikan Ulang',
                'nama_ki_komunal' => 'nullable|string|max:255',
                'komunitas_asal' => 'nullable|string|max:255',
                'daerah_asal' => 'nullable|string|max:255',
                'media' => 'nullable|array',
                'media.*' => 'file|mimes:jpeg,png,jpg,gif,mp4,webm,ogg,mov|max:1048576',
                'link_resource' => 'nullable|string',
            ]);

            // Set default status if not provided
            if (empty($validated['status'])) {
                $validated['status'] = 'Belum Divalidasi';
            }

            // Log the validated data for debugging
            Log::info('Validated data:', $validated);

            DB::beginTransaction();

            try {
                // Handle file upload
                $filename = null;
                if ($request->hasFile('gambar')) {
                    $path = $request->file('gambar')->store('gambar', 'public');
                    $validated['gambar'] = basename($path);
                }

                // Set default values if empty
                if (empty($validated['nama_ki_komunal'])) {
                    $validated['nama_ki_komunal'] = $validated['judul'];
                }

                if (empty($validated['komunitas_asal'])) {
                    $validated['komunitas_asal'] = '-';
                }

                // Ensure status has a valid value
                if (!in_array($validated['status'], ['Telah Divalidasi','Telah Diperbaiki','Permohonan Baru','Proses Perbaikan','Ditolak','Belum Divalidasi', 'Perbaikan Ulang'])) {
                    $validated['status'] = 'Belum Divalidasi';
                }

                // Log data before creating
                Log::info('Data to be inserted:', $validated);

                // Create the record
                $ebt = EbtModels::create($validated);

                if (!$ebt) {
                    throw new \Exception('Failed to create EBT record');
                }

                // Handle multiple media uploads
                if ($request->hasFile('media')) {
                    $mediaFiles = $request->file('media');
                    $mediaNames = [];
                    
                    // Set unlimited time limit for large file uploads
                    set_time_limit(0);
                    
                    foreach ($mediaFiles as $media) {
                        try {
                            $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $media->getClientOriginalName());
                            
                            // Log file info for debugging
                            Log::info('Uploading media file:', [
                                'original_name' => $media->getClientOriginalName(),
                                'size' => $media->getSize(),
                                'mime_type' => $media->getMimeType(),
                                'filename' => $filename
                            ]);
                            
                            $media->move(public_path('media'), $filename);
                            $mediaNames[] = $filename;
                            
                            Log::info('Media file uploaded successfully: ' . $filename);
                        } catch (\Exception $e) {
                            Log::error('Error uploading media file: ' . $e->getMessage());
                            throw new \Exception('Gagal mengupload file media: ' . $media->getClientOriginalName() . ' - ' . $e->getMessage());
                        }
                    }
                    $ebt->media = $mediaNames;
                    $ebt->save();
                }

                if ($request->filled('link_resource')) {
                    $links = preg_split('/\r?\n/', $request->input('link_resource'));
                    $links = array_filter(array_map('trim', $links));
                    $validated['link_resource'] = $links;
                }

                DB::commit();

                return redirect()
                    ->route('admin.ebt.index')
                    ->with('success', 'EBT berhasil ditambahkan');

            } catch (\Exception $e) {
                DB::rollback();
                
                // If there was an uploaded file, try to delete it
                if (isset($validated['gambar'])) {
                    Storage::disk('public')->delete('gambar/' . $validated['gambar']);
                }

                throw $e;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            Log::error('Validation error:', $e->errors());
            
            return back()
                ->withInput()
                ->withErrors($e->errors());
                
        } catch (\Exception $e) {
            // Log the error with more details
            Log::error('Error creating EBT: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
            Log::error('Request data: ', $request->all());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $ebt = EbtModels::findOrFail($id);
        $statusOptions = EbtModels::getStatusOptions();
        return view('admin.ebt.edit', compact('ebt', 'statusOptions'));
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $ebt = EbtModels::findOrFail($id);
            
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'required|string',
                'isi' => 'required|string',
                'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'status' => 'required|in:Telah Divalidasi,Telah Diperbaiki,Permohonan Baru,Proses Perbaikan,Ditolak,Belum Divalidasi, Perbaikan Ulang',
                'nama_ki_komunal' => 'nullable|string|max:255',
                'komunitas_asal' => 'nullable|string|max:255',
                'daerah_asal' => 'nullable|string|max:255',
                'media' => 'nullable|array',
                'media.*' => 'file|mimes:jpeg,png,jpg,gif,mp4,webm,ogg,mov|max:1048576',
                'link_resource' => 'nullable|string',
            ]);

            if ($request->hasFile('gambar')) {
                // Delete old image
                if ($ebt->gambar) {
                    Storage::disk('public')->delete('gambar/' . $ebt->gambar);
                }

                $path = $request->file('gambar')->store('gambar', 'public');
                $validated['gambar'] = basename($path);
            }

            // Set default values if empty
            if (empty($validated['nama_ki_komunal'])) {
                $validated['nama_ki_komunal'] = $validated['judul'];
            }

            if (empty($validated['komunitas_asal'])) {
                $validated['komunitas_asal'] = '-';
            }

            if (!$ebt->update($validated)) {
                throw new \Exception('Failed to update EBT record');
            }

            // Handle multiple media uploads
            if ($request->hasFile('media')) {
                $mediaFiles = $request->file('media');
                $mediaNames = [];
                
                // Set unlimited time limit for large file uploads
                set_time_limit(0);
                
                foreach ($mediaFiles as $media) {
                    try {
                        $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $media->getClientOriginalName());
                        
                        // Log file info for debugging
                        Log::info('Uploading media file:', [
                            'original_name' => $media->getClientOriginalName(),
                            'size' => $media->getSize(),
                            'mime_type' => $media->getMimeType(),
                            'filename' => $filename
                        ]);
                        
                        $media->move(public_path('media'), $filename);
                        $mediaNames[] = $filename;
                        
                        Log::info('Media file uploaded successfully: ' . $filename);
                    } catch (\Exception $e) {
                        Log::error('Error uploading media file: ' . $e->getMessage());
                        throw new \Exception('Gagal mengupload file media: ' . $media->getClientOriginalName() . ' - ' . $e->getMessage());
                    }
                }
                $ebt->media = $mediaNames;
                $ebt->save();
            }

            if ($request->filled('link_resource')) {
                $links = preg_split('/\r?\n/', $request->input('link_resource'));
                $links = array_filter(array_map('trim', $links));
                $validated['link_resource'] = $links;
            }

            DB::commit();

            return redirect()
                ->route('admin.ebt.index')
                ->with('success', 'EBT berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error('Error updating EBT: ' . $e->getMessage());

            // If there was an uploaded file, try to delete it
            if (isset($validated['gambar'])) {
                Storage::disk('public')->delete('gambar/' . $validated['gambar']);
            }

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $ebt = EbtModels::findOrFail($id);
            
            // Delete image if exists
            if ($ebt->gambar) {
                Storage::disk('public')->delete('gambar/' . $ebt->gambar);
            }

            $ebt->delete();

            return redirect()
                ->route('admin.ebt.index')
                ->with('success', 'EBT berhasil dihapus');

        } catch (\Exception $e) {
            Log::error('Error deleting EBT: ' . $e->getMessage());
            
            return back()->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }

    // Import Excel
    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls',
        ]);

        $file = $request->file('file_excel');
        $data = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath())
            ->getActiveSheet()
            ->toArray(null, true, true, true);

        // Mapping nama kolom excel ke field tabel (hanya 3 kolom yang dibutuhkan)
        $excelToDbMap = [
            'Nama KI Komunal' => 'judul',
            'Komunitas Asal' => 'komunitas_asal',
            'Status' => 'status',
        ];
        // Field yang ingin diisi ke database
        $modelFields = [
            'judul', 'komunitas_asal', 'status'
        ];

        // Ambil header dari baris pertama Excel
        $headerRow = $data[1];
        $headerMap = [];
        foreach ($headerRow as $col => $headerName) {
            $headerName = trim($headerName);
            if (isset($excelToDbMap[$headerName])) {
                $headerMap[$col] = $excelToDbMap[$headerName];
            }
        }

        $rows = array_slice($data, 1);
        $inserted = 0;
        foreach ($rows as $row) {
            $rowAssoc = [];
            // Isi berdasarkan modelFields
            foreach ($modelFields as $field) {
                // Cari kolom di Excel yang sesuai dengan field
                $colKey = array_search($field, $headerMap);
                $value = null;
                if ($colKey !== false && isset($row[$colKey]) && $row[$colKey] !== null && $row[$colKey] !== '') {
                    $value = $row[$colKey];
                } else {
                    $value = 'perlu input(' . $field . ')';
                }
                $rowAssoc[$field] = $value;
            }
            // Validasi minimal judul
            if (!empty($rowAssoc['judul']) && $rowAssoc['judul'] !== 'perlu input(judul)') {
                EbtModels::create($rowAssoc);
                $inserted++;
            }
        }
        return redirect()->route('admin.ebt.index')->with('success', "Import selesai. $inserted data berhasil diimport.");
    }

    // Download template excel
    public function template()
    {
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ];
        $file = public_path('template_ebt.xlsx');
        if (!file_exists($file)) {
            // Generate template jika belum ada
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $fields = ['judul', 'deskripsi', 'isi', 'gambar', 'status', 'daerah_asal', 'nama_ki_komunal', 'komunitas_asal'];
            foreach ($fields as $i => $field) {
                $sheet->setCellValueByColumnAndRow($i+1, 1, $field);
            }
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save($file);
        }
        return response()->download($file, 'template_ebt.xlsx', $headers);
    }
}