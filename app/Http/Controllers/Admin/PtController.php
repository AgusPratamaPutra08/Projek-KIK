<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PtModels;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Illuminate\Support\Facades\Storage;

class PtController extends Controller
{
    public function index(Request $request) {
        $query = PtModels::query();
        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function($q) use ($keyword) {
                $q->where('judul', 'like', "%$keyword%")
                  ->orWhere('daerah_asal', 'like', "%$keyword%")
                  ->orWhere('status', 'like', "%$keyword%")
                  ->orWhere('komunitas_asal', 'like', "%$keyword%")
                  ->orWhere('nama_pt', 'like', "%$keyword%")
                  ->orWhere('isi', 'like', "%$keyword%")
                  ->orWhere('deskripsi', 'like', "%$keyword%")
                ;
            });
        }
        $pts = $query->orderByDesc('id')->get();
        return view('admin.pt.index', compact('pts'));
    }
    public function create() {
        return view('admin.pt.create');
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'judul' => 'required',
            'gambar' => 'nullable|image',
            'deskripsi' => 'required',
            'isi' => 'required',
            'nama_pt' => 'required',
            'komunitas_asal' => 'required',
            'status' => 'required',
            'daerah_asal' => 'nullable',
            'media' => 'nullable|array',
            'media.*' => 'file|mimes:jpeg,png,jpg,gif,mp4,webm,ogg,mov|max:1048576',
            'link_resource' => 'nullable|string',
        ]);
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('gambar', 'public');
            $validated['gambar'] = basename($path);
        }
        // Proses upload media tambahan
        if ($request->hasFile('media')) {
            $mediaFiles = $request->file('media');
            $mediaNames = [];
            
            // Set unlimited time limit for large file uploads
            set_time_limit(0);
            
            foreach ($mediaFiles as $media) {
                try {
                    $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $media->getClientOriginalName());
                    if (!file_exists(public_path('media'))) {
                        mkdir(public_path('media'), 0755, true);
                    }
                    
                    // Log file info for debugging
                    \Log::info('Uploading PT media file:', [
                        'original_name' => $media->getClientOriginalName(),
                        'size' => $media->getSize(),
                        'mime_type' => $media->getMimeType(),
                        'filename' => $filename
                    ]);
                    
                    $media->move(public_path('media'), $filename);
                    $mediaNames[] = $filename;
                    
                    \Log::info('PT media file uploaded successfully: ' . $filename);
                } catch (\Exception $e) {
                    \Log::error('Error uploading PT media file: ' . $e->getMessage());
                    throw new \Exception('Gagal mengupload file media: ' . $media->getClientOriginalName() . ' - ' . $e->getMessage());
                }
            }
            $validated['media'] = $mediaNames;
        }
        // Proses link resource
        if ($request->filled('link_resource')) {
            $links = preg_split('/\r?\n/', $request->input('link_resource'));
            $links = array_filter(array_map('trim', $links));
            $validated['link_resource'] = $links;
        }
        PtModels::create($validated);
        return redirect()->route('admin.pt.index')->with('success', 'Data PT berhasil ditambahkan!');
    }
    public function edit(PtModels $pt) {
        return view('admin.pt.edit', compact('pt'));
    }
    public function update(Request $request, PtModels $pt) {
        $validated = $request->validate([
            'judul' => 'required',
            'gambar' => 'nullable|image',
            'deskripsi' => 'required',
            'isi' => 'required',
            'nama_pt' => 'required',
            'komunitas_asal' => 'required',
            'status' => 'required',
            'daerah_asal' => 'nullable',
            'media' => 'nullable|array',
            'media.*' => 'file|mimes:jpeg,png,jpg,gif,mp4,webm,ogg,mov|max:1048576',
            'link_resource' => 'nullable|string',
        ]);
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($pt->gambar) {
                Storage::disk('public')->delete('gambar/' . $pt->gambar);
            }
            $path = $request->file('gambar')->store('gambar', 'public');
            $validated['gambar'] = basename($path);
        }
        // Proses upload media tambahan
        if ($request->hasFile('media')) {
            $mediaFiles = $request->file('media');
            $mediaNames = [];
            
            // Set unlimited time limit for large file uploads
            set_time_limit(0);
            
            foreach ($mediaFiles as $media) {
                try {
                    $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $media->getClientOriginalName());
                    if (!file_exists(public_path('media'))) {
                        mkdir(public_path('media'), 0755, true);
                    }
                    
                    // Log file info for debugging
                    \Log::info('Uploading PT media file:', [
                        'original_name' => $media->getClientOriginalName(),
                        'size' => $media->getSize(),
                        'mime_type' => $media->getMimeType(),
                        'filename' => $filename
                    ]);
                    
                    $media->move(public_path('media'), $filename);
                    $mediaNames[] = $filename;
                    
                    \Log::info('PT media file uploaded successfully: ' . $filename);
                } catch (\Exception $e) {
                    \Log::error('Error uploading PT media file: ' . $e->getMessage());
                    throw new \Exception('Gagal mengupload file media: ' . $media->getClientOriginalName() . ' - ' . $e->getMessage());
                }
            }
            $validated['media'] = $mediaNames;
        } else {
            // Jika tidak upload media baru, tetap gunakan media lama
            $validated['media'] = $pt->media;
        }
        // Proses link resource
        if ($request->filled('link_resource')) {
            $links = preg_split('/\r?\n/', $request->input('link_resource'));
            $links = array_filter(array_map('trim', $links));
            $validated['link_resource'] = $links;
        } else {
            $validated['link_resource'] = $pt->link_resource;
        }
        $pt->update($validated);
        return redirect()->route('admin.pt.index')->with('success', 'Data PT berhasil diupdate!');
    }
    public function destroy(PtModels     $pt) {
        if ($pt->gambar) {
            Storage::disk('public')->delete('gambar/' . $pt->gambar);
        }
        $pt->delete();
        return redirect()->route('admin.pt.index')->with('success', 'Data PT berhasil dihapus!');
    }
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

        $rows = array_slice($data, 2);
        $inserted = 0;
        foreach ($rows as $row) {
            $rowData = [];
            foreach ($modelFields as $field) {
                $rowData[$field] = null;
            }
            foreach ($headerMap as $col => $field) {
                $value = isset($row[$col]) ? trim($row[$col]) : null;
                $rowData[$field] = $value !== null && $value !== '' ? $value : 'perlu input(' . $field . ')';
            }
            // Cek minimal field wajib
            if (!empty($rowData['judul']) && !str_starts_with($rowData['judul'], 'perlu input')) {
                PtModels::create($rowData);
                $inserted++;
            }
        }
        return redirect()->route('admin.pt.index')->with('success', "Import selesai. $inserted data berhasil diimport.");
    }

    public function template()
    {
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ];
        $file = public_path('template_pt.xlsx');
        if (!file_exists($file)) {
            // Generate template jika belum ada
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $fields = ['judul', 'deskripsi', 'isi', 'gambar', 'status', 'daerah_asal', 'nama_pt', 'komunitas_asal'];
            foreach ($fields as $i => $field) {
                $sheet->setCellValueByColumnAndRow($i+1, 1, $field);
            }
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save($file);
        }
        return response()->download($file, 'template_pt.xlsx', $headers);
    }
} 