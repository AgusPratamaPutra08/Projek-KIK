<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PigModels;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class PigController extends Controller
{
    public function index(Request $request)
    {
        $query = PigModels::query();

        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function($q) use ($keyword) {
                $q->where('judul', 'like', "%$keyword%")
                  ->orWhere('daerah_asal', 'like', "%$keyword%")
                  ->orWhere('status', 'like', "%$keyword%")
                  ->orWhere('komunitas_asal', 'like', "%$keyword%")
                  ->orWhere('nama_pig', 'like', "%$keyword%")
                ;
            });
        }

        $pigs = $query->orderByDesc('created_at')->paginate(1000000);
        $statusOptions = PigModels::getStatusOptions();
        return view('admin.pig.index', compact('pigs', 'statusOptions'));
    }

    public function create()
    {
        $statusOptions = PigModels::getStatusOptions();
        return view('admin.pig.create', compact('statusOptions'));
    }

    public function store(Request $request)
    {
        try {
            // Set unlimited time for large uploads
            set_time_limit(0);
            
            // Validate the request
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'required|string',
                'isi' => 'required|string',
                'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                'status' => 'nullable|in:telah divalidasi,telah diperbaiki,proses perbaikan,permohonan baru,perbaikan ulang',
                'nama_pig' => 'required|string|max:255',
                'komunitas_asal' => 'required|string|max:255',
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
                }

                // Set default values if empty
                if (empty($validated['daerah_asal'])) {
                    $validated['daerah_asal'] = null;
                }

                // Ensure status has a valid value
                if (!in_array($validated['status'], ['telah divalidasi','telah diperbaiki','proses perbaikan','permohonan baru','perbaikan ulang'])) {
                    $validated['status'] = 'permohonan baru';
                }

                // Log data before creating
                Log::info('Data to be inserted:', $validated);

                // Create the record
                $pig = PigModels::create($validated);

                if (!$pig) {
                    throw new \Exception('Failed to create PIG record');
                }

                // Handle multiple media uploads
                if ($request->hasFile('media')) {
                    $mediaFiles = $request->file('media');
                    $mediaNames = [];
                    
                    Log::info('Starting media upload for PIG ID: ' . $pig->id . ', Files count: ' . count($mediaFiles));
                    
                    foreach ($mediaFiles as $index => $media) {
                        $originalName = $media->getClientOriginalName();
                        $fileSize = $media->getSize();
                        
                        Log::info("Uploading media file " . ($index + 1) . ": {$originalName} (Size: " . number_format($fileSize / 1024 / 1024, 2) . " MB)");
                        
                        $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $originalName);
                        $media->move(public_path('media'), $filename);
                        $mediaNames[] = $filename;
                        
                        Log::info("Successfully uploaded: {$filename}");
                    }
                    
                    $pig->media = $mediaNames;
                    $pig->save();
                    
                    Log::info('Completed media upload for PIG ID: ' . $pig->id . ', Total files: ' . count($mediaNames));
                }

                if ($request->filled('link_resource')) {
                    $links = preg_split('/\r?\n/', $request->input('link_resource'));
                    $links = array_filter(array_map('trim', $links));
                    $pig->link_resource = $links;
                    $pig->save();
                }

                DB::commit();

                return redirect()
                    ->route('admin.pig.index')
                    ->with('success', 'PIG berhasil ditambahkan');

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
            Log::error('Error creating PIG: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
            Log::error('Request data: ', $request->all());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $pig = PigModels::findOrFail($id);
        $statusOptions = PigModels::getStatusOptions();
        return view('admin.pig.edit', compact('pig', 'statusOptions'));
    }

    public function update(Request $request, $id)
    {
        // Set unlimited time for large uploads
        set_time_limit(0);
        
        DB::beginTransaction();

        try {
            $pig = PigModels::findOrFail($id);
            
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'required|string',
                'isi' => 'required|string',
                'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'status' => 'required|in:telah divalidasi,telah diperbaiki,proses perbaikan,permohonan baru,perbaikan ulang',
                'nama_pig' => 'required|string|max:255',
                'komunitas_asal' => 'required|string|max:255',
                'daerah_asal' => 'nullable|string|max:100',
                'media' => 'nullable|array',
                'media.*' => 'file|mimes:jpeg,png,jpg,gif,mp4,webm,ogg,mov|max:1073741824', // 1GB
                'link_resource' => 'nullable|string',
            ]);

            if ($request->hasFile('gambar')) {
                // Delete old image
                if ($pig->gambar) {
                    Storage::disk('public')->delete('gambar/' . $pig->gambar);
                }

                $path = $request->file('gambar')->store('gambar', 'public');
                $validated['gambar'] = basename($path);
            }

            // Set default values if empty
            if (empty($validated['daerah_asal'])) {
                $validated['daerah_asal'] = null;
            }

            if (!$pig->update($validated)) {
                throw new \Exception('Failed to update PIG record');
            }

            // Handle multiple media uploads
            if ($request->hasFile('media')) {
                $mediaFiles = $request->file('media');
                $mediaNames = [];
                
                Log::info('Starting media upload for PIG ID: ' . $pig->id . ', Files count: ' . count($mediaFiles));
                
                foreach ($mediaFiles as $index => $media) {
                    $originalName = $media->getClientOriginalName();
                    $fileSize = $media->getSize();
                    
                    Log::info("Uploading media file " . ($index + 1) . ": {$originalName} (Size: " . number_format($fileSize / 1024 / 1024, 2) . " MB)");
                    
                    $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $originalName);
                    $media->move(public_path('media'), $filename);
                    $mediaNames[] = $filename;
                    
                    Log::info("Successfully uploaded: {$filename}");
                }
                
                $pig->media = $mediaNames;
                $pig->save();
                
                Log::info('Completed media upload for PIG ID: ' . $pig->id . ', Total files: ' . count($mediaNames));
            }

            if ($request->filled('link_resource')) {
                $links = preg_split('/\r?\n/', $request->input('link_resource'));
                $links = array_filter(array_map('trim', $links));
                $pig->link_resource = $links;
                $pig->save();
            }

            DB::commit();

            return redirect()
                ->route('admin.pig.index')
                ->with('success', 'PIG berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error('Error updating PIG: ' . $e->getMessage());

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
            $pig = PigModels::findOrFail($id);
            
            // Delete image if exists
            if ($pig->gambar) {
                Storage::disk('public')->delete('gambar/' . $pig->gambar);
            }

            // Delete media files if exist
            if ($pig->media && is_array($pig->media)) {
                foreach ($pig->media as $mediaFile) {
                    if (file_exists(public_path('media/' . $mediaFile))) {
                        unlink(public_path('media/' . $mediaFile));
                    }
                }
            }

            $pig->delete();

            return redirect()
                ->route('admin.pig.index')
                ->with('success', 'PIG berhasil dihapus');

        } catch (\Exception $e) {
            Log::error('Error deleting PIG: ' . $e->getMessage());
            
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

        // Mapping nama kolom excel ke field tabel
        $excelToDbMap = [
            'Nama KI Komunal' => 'judul',
            'Komunitas Asal' => 'komunitas_asal',
            'Status' => 'status',
        ];
        
        // Field yang ingin diisi ke database
        $modelFields = [
            'judul', 'nama_pig', 'komunitas_asal', 'daerah_asal', 'deskripsi', 'isi', 'status'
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
            // Validasi minimal judul dan nama_pig
            if (!empty($rowAssoc['judul']) && $rowAssoc['judul'] !== 'perlu input(judul)') {
                PigModels::create($rowAssoc);
                $inserted++;
            }
        }
        return redirect()->route('admin.pig.index')->with('success', "Import selesai. $inserted data berhasil diimport.");
    }

    // Download template excel
    public function template()
    {
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ];
        $file = public_path('template_pig.xlsx');
        if (!file_exists($file)) {
            // Generate template jika belum ada
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $fields = ['judul', 'nama_pig', 'komunitas_asal', 'daerah_asal', 'deskripsi', 'isi', 'status'];
            foreach ($fields as $i => $field) {
                $sheet->setCellValueByColumnAndRow($i+1, 1, $field);
            }
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save($file);
        }
        return response()->download($file, 'template_pig.xlsx', $headers);
    }
}