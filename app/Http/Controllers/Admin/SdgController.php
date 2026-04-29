<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sdg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class SdgController extends Controller
{
    public function index(Request $request)
    {
        $query = Sdg::query();

        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function($q) use ($keyword) {
                $q->where('judul', 'like', "%$keyword%")
                  ->orWhere('nama_sdg', 'like', "%$keyword%")
                  ->orWhere('daerah_asal', 'like', "%$keyword%")
                  ->orWhere('status', 'like', "%$keyword%")
                  ->orWhere('komunitas_asal', 'like', "%$keyword%")
                ;
            });
        }

        $sdgs = $query->orderByDesc('created_at')->paginate(1000000);
        $statusOptions = Sdg::getStatusOptions();
        return view('admin.sdg.index', compact('sdgs', 'statusOptions'));
    }

    public function create()
    {
        $statusOptions = Sdg::getStatusOptions();
        return view('admin.sdg.create', compact('statusOptions'));
    }

    public function store(Request $request)
    {
        try {
            // Set unlimited time for large uploads
            set_time_limit(0);
            
            // Validate the request
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'isi' => 'nullable|string',
                'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'status' => 'nullable|in:telah divalidassi,telah diperbaiki,proses perbaikan,permohonan baru,perbaikan ulang',
                'nama_sdg' => 'nullable|string|max:255',
                'komunitas_asal' => 'nullable|string|max:255',
                'daerah_asal' => 'nullable|string|max:100',
                'media' => 'nullable|array',
                'media.*' => 'file|mimes:jpeg,png,jpg,gif,mp4,webm,ogg,mov|max:1073741824', // 1GB
                'link_resource' => 'nullable|string',
            ]);

            // Set default status if not provided
            if (empty($validated['status'])) {
                $validated['status'] = 'permohonan baru';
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
                } else {
                    // Set default gambar jika tidak ada upload
                    $validated['gambar'] = null;
                }

                // Set default values if empty
                if (empty($validated['nama_sdg'])) {
                    $validated['nama_sdg'] = $validated['judul'];
                }

                if (empty($validated['komunitas_asal'])) {
                    $validated['komunitas_asal'] = '-';
                }

                if (empty($validated['deskripsi'])) {
                    $validated['deskripsi'] = 'Deskripsi untuk ' . $validated['judul'];
                }

                if (empty($validated['isi'])) {
                    $validated['isi'] = 'Isi untuk ' . $validated['judul'];
                }

                // Ensure status has a valid value
                if (empty($validated['status']) || !in_array($validated['status'], ['telah divalidassi','telah diperbaiki','proses perbaikan','permohonan baru','perbaikan ulang'])) {
                    $validated['status'] = 'permohonan baru';
                }

                // Log data before creating
                Log::info('Data to be inserted:', $validated);

                // Create the record
                $sdg = Sdg::create($validated);

                if (!$sdg) {
                    throw new \Exception('Failed to create SDG record');
                }

                // Handle multiple media uploads
                if ($request->hasFile('media')) {
                    $mediaFiles = $request->file('media');
                    $mediaNames = [];
                    
                    Log::info('Starting media upload for SDG ID: ' . $sdg->id . ', Files count: ' . count($mediaFiles));
                    
                    foreach ($mediaFiles as $index => $media) {
                        $originalName = $media->getClientOriginalName();
                        $fileSize = $media->getSize();
                        
                        Log::info("Uploading media file " . ($index + 1) . ": {$originalName} (Size: " . number_format($fileSize / 1024 / 1024, 2) . " MB)");
                        
                        $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $originalName);
                        $media->move(public_path('media'), $filename);
                        $mediaNames[] = $filename;
                        
                        Log::info("Successfully uploaded: {$filename}");
                    }
                    
                    $sdg->media = $mediaNames;
                    $sdg->save();
                    
                    Log::info('Completed media upload for SDG ID: ' . $sdg->id . ', Total files: ' . count($mediaNames));
                }

                if ($request->filled('link_resource')) {
                    $links = preg_split('/\r?\n/', $request->input('link_resource'));
                    $links = array_filter(array_map('trim', $links));
                    $sdg->link_resource = $links;
                    $sdg->save();
                }

                DB::commit();

                return redirect()
                    ->route('admin.sdg.index')
                    ->with('success', 'SDG berhasil ditambahkan');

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
            Log::error('Error creating SDG: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
            Log::error('Request data: ', $request->all());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $sdg = Sdg::findOrFail($id);
        $statusOptions = Sdg::getStatusOptions();
        return view('admin.sdg.edit', compact('sdg', 'statusOptions'));
    }

    public function update(Request $request, $id)
    {
        // Set unlimited time for large uploads
        set_time_limit(0);
        
        DB::beginTransaction();

        try {
            $sdg = Sdg::findOrFail($id);
            
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'isi' => 'nullable|string',
                'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'status' => 'required|in:telah divalidassi,telah diperbaiki,proses perbaikan,permohonan baru,perbaikan ulang',
                'nama_sdg' => 'nullable|string|max:255',
                'komunitas_asal' => 'nullable|string|max:255',
                'daerah_asal' => 'nullable|string|max:100',
                'media' => 'nullable|array',
                'media.*' => 'file|mimes:jpeg,png,jpg,gif,mp4,webm,ogg,mov|max:1073741824', // 1GB
                'link_resource' => 'nullable|string',
            ]);

            if ($request->hasFile('gambar')) {
                // Delete old image
                if ($sdg->gambar) {
                    Storage::disk('public')->delete('gambar/' . $sdg->gambar);
                }

                $path = $request->file('gambar')->store('gambar', 'public');
                $validated['gambar'] = basename($path);
            }

            // Set default values if empty
            if (empty($validated['nama_sdg'])) {
                $validated['nama_sdg'] = $validated['judul'];
            }

            if (empty($validated['komunitas_asal'])) {
                $validated['komunitas_asal'] = '-';
            }

            if (empty($validated['deskripsi'])) {
                $validated['deskripsi'] = 'Deskripsi untuk ' . $validated['judul'];
            }

            if (empty($validated['isi'])) {
                $validated['isi'] = 'Isi untuk ' . $validated['judul'];
            }

            if (!$sdg->update($validated)) {
                throw new \Exception('Failed to update SDG record');
            }

            // Handle multiple media uploads
            if ($request->hasFile('media')) {
                $mediaFiles = $request->file('media');
                $mediaNames = [];
                
                Log::info('Starting media upload for SDG ID: ' . $sdg->id . ', Files count: ' . count($mediaFiles));
                
                foreach ($mediaFiles as $index => $media) {
                    $originalName = $media->getClientOriginalName();
                    $fileSize = $media->getSize();
                    
                    Log::info("Uploading media file " . ($index + 1) . ": {$originalName} (Size: " . number_format($fileSize / 1024 / 1024, 2) . " MB)");
                    
                    $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $originalName);
                    $media->move(public_path('media'), $filename);
                    $mediaNames[] = $filename;
                    
                    Log::info("Successfully uploaded: {$filename}");
                }
                
                $sdg->media = $mediaNames;
                $sdg->save();
                
                Log::info('Completed media upload for SDG ID: ' . $sdg->id . ', Total files: ' . count($mediaNames));
            }

            if ($request->filled('link_resource')) {
                $links = preg_split('/\r?\n/', $request->input('link_resource'));
                $links = array_filter(array_map('trim', $links));
                $sdg->link_resource = $links;
                $sdg->save();
            }

            DB::commit();

            return redirect()
                ->route('admin.sdg.index')
                ->with('success', 'SDG berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error('Error updating SDG: ' . $e->getMessage());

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
            $sdg = Sdg::findOrFail($id);
            
            // Delete image if exists
            if ($sdg->gambar) {
                Storage::disk('public')->delete('gambar/' . $sdg->gambar);
            }

            // Delete media files if exist
            if ($sdg->media && is_array($sdg->media)) {
                foreach ($sdg->media as $mediaFile) {
                    if (file_exists(public_path('media/' . $mediaFile))) {
                        unlink(public_path('media/' . $mediaFile));
                    }
                }
            }

            $sdg->delete();

            return redirect()
                ->route('admin.sdg.index')
                ->with('success', 'SDG berhasil dihapus');

        } catch (\Exception $e) {
            Log::error('Error deleting SDG: ' . $e->getMessage());
            
            return back()->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }

    // Import Excel
    public function import(Request $request)
    {
        try {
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
                        if ($field === 'status') {
                            $value = 'permohonan baru';
                        } else {
                            $value = 'perlu input(' . $field . ')';
                        }
                    }
                    $rowAssoc[$field] = $value;
                }
                // Validasi minimal judul
                if (!empty($rowAssoc['judul']) && $rowAssoc['judul'] !== 'perlu input(judul)') {
                    // Set default values seperti di EbtController
                    if (empty($rowAssoc['komunitas_asal']) || $rowAssoc['komunitas_asal'] === 'perlu input(komunitas_asal)') {
                        $rowAssoc['komunitas_asal'] = '-';
                    }
                    if (empty($rowAssoc['status']) || $rowAssoc['status'] === 'perlu input(status)') {
                        $rowAssoc['status'] = 'permohonan baru';
                    }
                    
                    // Tambahkan field yang required tapi tidak ada di import
                    $rowAssoc['nama_sdg'] = $rowAssoc['judul']; // Default menggunakan judul
                    $rowAssoc['deskripsi'] = 'Deskripsi untuk ' . $rowAssoc['judul'];
                    $rowAssoc['isi'] = 'Isi untuk ' . $rowAssoc['judul'];
                    $rowAssoc['daerah_asal'] = null; // Bisa null
                    $rowAssoc['gambar'] = null; // Akan diisi nanti saat edit
                    $rowAssoc['media'] = []; // Array kosong untuk JSON
                    $rowAssoc['link_resource'] = []; // Array kosong untuk JSON
                    
                    Sdg::create($rowAssoc);
                    $inserted++;
                }
            }
            return redirect()->route('admin.sdg.index')->with('success', "Import selesai. $inserted data berhasil diimport.");
        } catch (\Exception $e) {
            Log::error('Error importing SDG: ' . $e->getMessage());
            return redirect()->route('admin.sdg.index')->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    // Download template excel
    public function template()
    {
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ];
        $file = public_path('template_sdg.xlsx');
        if (!file_exists($file)) {
            // Generate template jika belum ada
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            // Sesuaikan dengan field yang ada di database dan mapping Excel
            $fields = ['Nama KI Komunal', 'Komunitas Asal', 'Status'];
            foreach ($fields as $i => $field) {
                $sheet->setCellValueByColumnAndRow($i+1, 1, $field);
            }
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save($file);
        }
        return response()->download($file, 'template_sdg.xlsx', $headers);
    }
}