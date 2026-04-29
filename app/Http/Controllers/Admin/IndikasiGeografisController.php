<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IndikasiGeografis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class IndikasiGeografisController extends Controller
{
    public function index(Request $request) {
        $query = IndikasiGeografis::query();

        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function($q) use ($keyword) {
                $q->where('no_indikasi_geografis', 'like', "%$keyword%")
                  ->orWhere('judul', 'like', "%$keyword%")
                  ->orWhere('nama_pemilik', 'like', "%$keyword%")
                  ->orWhere('status', 'like', "%$keyword%")
                  ->orWhere('karakteristik', 'like', "%$keyword%")
                  ->orWhere('lingkungan', 'like', "%$keyword%")
                  ->orWhere('batas_wilayah', 'like', "%$keyword%")
                ;
            });
        }

        $indikasiGeografis = $query->orderBy('id', 'desc')->get();
        return view('admin.indikasi-geografis.index', compact('indikasiGeografis'));
    }
    public function create() {
        return view('admin.indikasi-geografis.create');
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'no_indikasi_geografis' => 'required|unique:indikasi_geografis',
            'judul' => 'required|string|max:255',
            'tgl_pemberian' => 'required|date',
            'status' => 'required',
            'logo' => 'nullable|image',
            'karakteristik' => 'required',
            'lingkungan' => 'required',
            'batas_wilayah' => 'required',
            'nama_pemilik' => 'required',
            'daerah_asal' => 'required',
        ]);
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('gambar', 'public');
        }
        IndikasiGeografis::create($validated);
        return redirect()->route('admin.indikasi-geografis.index')->with('success', 'Data berhasil ditambahkan!');
    }
    public function show(IndikasiGeografis $indikasi_geografi) {
        return view('admin.indikasi-geografis.show', compact('indikasi_geografi'));
    }
    public function edit(IndikasiGeografis $indikasi_geografi) {
        return view('admin.indikasi-geografis.edit', compact('indikasi_geografi'));
    }
    public function update(Request $request, IndikasiGeografis $indikasi_geografi) {
        $validated = $request->validate([
            'no_indikasi_geografis' => 'required|unique:indikasi_geografis,no_indikasi_geografis,' . $indikasi_geografi->id,
            'judul' => 'required|string|max:255',
            'tgl_pemberian' => 'required|date',
            'status' => 'required',
            'logo' => 'nullable|image',
            'karakteristik' => 'required',
            'lingkungan' => 'required',
            'batas_wilayah' => 'required',
            'nama_pemilik' => 'required',
            'daerah_asal' => 'required',
        ]);
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($indikasi_geografi->logo) {
                Storage::disk('public')->delete($indikasi_geografi->logo);
            }
            $validated['logo'] = $request->file('logo')->store('gambar', 'public');
        }
        $indikasi_geografi->update($validated);
        return redirect()->route('admin.indikasi-geografis.index')->with('success', 'Data berhasil diupdate!');
    }
    public function destroy(IndikasiGeografis $indikasi_geografi) {
        if ($indikasi_geografi->logo) {
            Storage::disk('public')->delete($indikasi_geografi->logo);
        }
        $indikasi_geografi->delete();
        return redirect()->route('admin.indikasi-geografis.index')->with('success', 'Data berhasil dihapus!');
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

            // Mapping nama kolom excel ke field tabel
            $excelToDbMap = [
                'No. Indikasi Geografis' => 'no_indikasi_geografis',
                'Judul' => 'judul',
                'Nama Pemilik' => 'nama_pemilik',
                'Status' => 'status',
                'Tanggal Pemberian' => 'tgl_pemberian',
                'Karakteristik' => 'karakteristik',
                'Lingkungan' => 'lingkungan',
                'Batas Wilayah' => 'batas_wilayah',
                'Daerah Asal' => 'daerah_asal',
            ];

            // Field yang ingin diisi ke database
            $modelFields = [
                'no_indikasi_geografis', 'judul', 'nama_pemilik', 'status', 'tgl_pemberian', 
                'karakteristik', 'lingkungan', 'batas_wilayah', 'daerah_asal'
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
                            $value = 'didaftar';
                        } else {
                            $value = 'perlu input(' . $field . ')';
                        }
                    }
                    $rowAssoc[$field] = $value;
                }
                // Validasi minimal no_indikasi_geografis
                if (!empty($rowAssoc['no_indikasi_geografis']) && $rowAssoc['no_indikasi_geografis'] !== 'perlu input(no_indikasi_geografis)') {
                    // Set default values
                    if (empty($rowAssoc['judul']) || $rowAssoc['judul'] === 'perlu input(judul)') {
                        $rowAssoc['judul'] = 'Judul Indikasi Geografis ' . $rowAssoc['no_indikasi_geografis'];
                    }
                    if (empty($rowAssoc['nama_pemilik']) || $rowAssoc['nama_pemilik'] === 'perlu input(nama_pemilik)') {
                        $rowAssoc['nama_pemilik'] = 'Pemilik ' . $rowAssoc['no_indikasi_geografis'];
                    }
                    if (empty($rowAssoc['status']) || $rowAssoc['status'] === 'perlu input(status)') {
                        $rowAssoc['status'] = 'didaftar';
                    }
                    if (empty($rowAssoc['tgl_pemberian']) || $rowAssoc['tgl_pemberian'] === 'perlu input(tgl_pemberian)') {
                        $rowAssoc['tgl_pemberian'] = now()->format('Y-m-d');
                    } else {
                        // Konversi format tanggal Indonesia ke format MySQL
                        $rowAssoc['tgl_pemberian'] = $this->convertIndonesianDate($rowAssoc['tgl_pemberian']);
                    }
                    if (empty($rowAssoc['karakteristik']) || $rowAssoc['karakteristik'] === 'perlu input(karakteristik)') {
                        $rowAssoc['karakteristik'] = 'Karakteristik untuk ' . $rowAssoc['no_indikasi_geografis'];
                    }
                    if (empty($rowAssoc['lingkungan']) || $rowAssoc['lingkungan'] === 'perlu input(lingkungan)') {
                        $rowAssoc['lingkungan'] = 'Lingkungan untuk ' . $rowAssoc['no_indikasi_geografis'];
                    }
                    if (empty($rowAssoc['batas_wilayah']) || $rowAssoc['batas_wilayah'] === 'perlu input(batas_wilayah)') {
                        $rowAssoc['batas_wilayah'] = 'Batas wilayah untuk ' . $rowAssoc['no_indikasi_geografis'];
                    }
                    if (empty($rowAssoc['daerah_asal']) || $rowAssoc['daerah_asal'] === 'perlu input(daerah_asal)') {
                        $rowAssoc['daerah_asal'] = 'Daerah asal untuk ' . $rowAssoc['no_indikasi_geografis'];
                    }
                    
                    // Tambahkan field yang required tapi tidak ada di import
                    $rowAssoc['logo'] = null; // Akan diisi nanti saat edit
                    
                    IndikasiGeografis::create($rowAssoc);
                    $inserted++;
                }
            }
            return redirect()->route('admin.indikasi-geografis.index')->with('success', "Import selesai. $inserted data berhasil diimport.");
        } catch (\Exception $e) {
            Log::error('Error importing Indikasi Geografis: ' . $e->getMessage());
            return redirect()->route('admin.indikasi-geografis.index')->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    // Download template excel
    public function template()
    {
        try {
            $headers = [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="template_indikasi_geografis.xlsx"',
            ];
            
            $file = public_path('template_indikasi_geografis.xlsx');
            
            // Pastikan direktori public ada
            if (!is_dir(public_path())) {
                mkdir(public_path(), 0755, true);
            }
            
            // Generate template jika belum ada atau force regenerate
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            // Set judul sheet
            $sheet->setTitle('Template Indikasi Geografis');
            
            // Sesuaikan dengan field yang ada di database dan mapping Excel
            $fields = [
                'No. Indikasi Geografis',
                'Judul',
                'Nama Pemilik', 
                'Status', 
                'Tanggal Pemberian', 
                'Karakteristik', 
                'Lingkungan', 
                'Batas Wilayah',
                'Daerah Asal'
            ];
            
            // Set header kolom
            foreach ($fields as $i => $field) {
                $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
                $sheet->setCellValue($column . '1', $field);
                
                // Styling header
                $sheet->getStyle($column . '1')->getFont()->setBold(true);
                $sheet->getStyle($column . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                $sheet->getStyle($column . '1')->getFill()->getStartColor()->setRGB('4472C4');
                $sheet->getStyle($column . '1')->getFont()->getColor()->setRGB('FFFFFF');
            }
            
            // Auto size kolom
            foreach (range('A', 'I') as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }
            
            // Tambahkan contoh data di baris kedua
            $exampleData = [
                'IG-001',
                'Indikasi Geografis Kopi Toraja',
                'Pemilik Contoh',
                'didaftar',
                '2024-01-15',
                'Karakteristik produk contoh',
                'Lingkungan produksi contoh',
                'Batas wilayah produksi contoh',
                'Sulawesi Selatan'
            ];
            
            foreach ($exampleData as $i => $data) {
                $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
                $sheet->setCellValue($column . '2', $data);
            }
            
            // Styling contoh data
            $sheet->getStyle('A2:I2')->getFont()->setItalic(true);
            $sheet->getStyle('A2:I2')->getFont()->getColor()->setRGB('808080');
            
            // Tambahkan catatan format tanggal di baris ketiga
            $sheet->setCellValue('A3', 'Catatan: Format tanggal yang didukung: YYYY-MM-DD, DD/MM/YYYY, DD-MM-YYYY, atau DD Bulan YYYY (contoh: 15 Januari 2024)');
            $sheet->getStyle('A3')->getFont()->setItalic(true);
            $sheet->getStyle('A3')->getFont()->getColor()->setRGB('FF0000');
            $sheet->getStyle('A3')->getFont()->setSize(10);
            
            // Tambahkan border
            $sheet->getStyle('A1:I2')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            
            // Simpan file
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save($file);
            
            // Pastikan file ada sebelum download
            if (!file_exists($file)) {
                throw new \Exception('Gagal membuat file template');
            }
            
            return response()->download($file, 'template_indikasi_geografis.xlsx', $headers);
            
        } catch (\Exception $e) {
            Log::error('Error generating Indikasi Geografis template: ' . $e->getMessage());
            return redirect()->route('admin.indikasi-geografis.index')
                ->with('error', 'Gagal membuat template: ' . $e->getMessage());
        }
    }

    /**
     * Konversi format tanggal Indonesia ke format MySQL (Y-m-d)
     */
    private function convertIndonesianDate($dateString)
    {
        try {
            // Mapping nama bulan Indonesia ke angka
            $bulanMap = [
                'Januari' => '01', 'Jan' => '01',
                'Februari' => '02', 'Feb' => '02',
                'Maret' => '03', 'Mar' => '03',
                'April' => '04', 'Apr' => '04',
                'Mei' => '05', 'May' => '05',
                'Juni' => '06', 'Jun' => '06',
                'Juli' => '07', 'Jul' => '07',
                'Agustus' => '08', 'Agu' => '08', 'Aug' => '08',
                'September' => '09', 'Sep' => '09',
                'Oktober' => '10', 'Okt' => '10', 'Oct' => '10',
                'November' => '11', 'Nov' => '11',
                'Desember' => '12', 'Des' => '12', 'Dec' => '12'
            ];

            // Bersihkan string tanggal
            $dateString = trim($dateString);
            
            // Coba parse dengan Carbon dulu (untuk format standar)
            try {
                $carbonDate = \Carbon\Carbon::parse($dateString);
                return $carbonDate->format('Y-m-d');
            } catch (\Exception $e) {
                // Jika gagal, coba parse format Indonesia
            }

            // Parse format Indonesia: "12 Mei 2022" atau "12/05/2022"
            if (preg_match('/(\d{1,2})\s+(\w+)\s+(\d{4})/', $dateString, $matches)) {
                $tanggal = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                $bulan = $matches[2];
                $tahun = $matches[3];
                
                if (isset($bulanMap[$bulan])) {
                    return $tahun . '-' . $bulanMap[$bulan] . '-' . $tanggal;
                }
            }
            
            // Parse format dengan slash: "12/05/2022"
            if (preg_match('/(\d{1,2})\/(\d{1,2})\/(\d{4})/', $dateString, $matches)) {
                $tanggal = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                $bulan = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                $tahun = $matches[3];
                return $tahun . '-' . $bulan . '-' . $tanggal;
            }
            
            // Parse format dengan dash: "12-05-2022"
            if (preg_match('/(\d{1,2})-(\d{1,2})-(\d{4})/', $dateString, $matches)) {
                $tanggal = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                $bulan = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                $tahun = $matches[3];
                return $tahun . '-' . $bulan . '-' . $tanggal;
            }

            // Jika semua format gagal, return tanggal hari ini
            Log::warning('Tidak bisa parse tanggal: ' . $dateString . ', menggunakan tanggal hari ini');
            return now()->format('Y-m-d');
            
        } catch (\Exception $e) {
            Log::error('Error converting date: ' . $dateString . ' - ' . $e->getMessage());
            return now()->format('Y-m-d');
        }
    }
} 