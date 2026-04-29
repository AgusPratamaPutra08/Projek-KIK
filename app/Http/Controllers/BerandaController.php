<?php

namespace App\Http\Controllers;

use App\Models\EbtModels;
use App\Models\IaModels;
use App\Models\PtModels;
use App\Models\Sdg;
use App\Models\PigModels;
use App\Models\IndikasiGeografis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;

class BerandaController extends Controller
{
    public function index()
    {
        // Menghitung jumlah data KIK (Pengetahuan Tradisional)
        $ebtCount = EbtModels::count();
        $iaCount = IaModels::count();
        $ptCount = PtModels::count();
        $sdgCount = Sdg::count();
        $pigCount = PigModels::count();
        $igCount = IndikasiGeografis::count();

        $kiktotal = $ebtCount +$iaCount + $ptCount + $sdgCount + $pigCount + $igCount;

        // Mengambil data statistik berdasarkan daerah asal
        $regionStats = $this->getRegionStatistics();

        // Ambil 3 berita terbaru
        // Ambil 3 berita terbaru yang tanggal_berita adalah hari ini
        $beritaList = \App\Models\Berita::whereDate('tanggal_berita', now()->toDateString())
            ->orderBy('tanggal_berita', 'desc')
            ->take(5)
            ->get();

        return view('beranda', compact(
            'ebtCount',
            'iaCount',
            'ptCount',
            'sdgCount',
            'pigCount',
            'igCount', 
            'kiktotal',
            'regionStats',
            'beritaList'
        ));
    }

    /**
     * Mengambil statistik data berdasarkan daerah asal
     */
    private function getRegionStatistics()
    {
        // ID yang sesuai dengan SVG map
        $svgRegions = [
            'Luwu Timur', 'Luwu Utara', 'Toraja Utara', 'Luwu', 'Sidenreng Rappang',
            'Pinrang', 'Enrekang', 'Wajo', 'Soppeng', 'Bone', 'Pangkep', 'Barru',
            'Sinjai', 'Bulukumba', 'Bantaeng', 'Jeneponto', 'Takalar', 'Maros',
            'Gowa', 'Selayar', 'Tana Toraja', 'Makassar', 'Pare-pare', 'Palopo'
        ];

        $regionStats = [];

        // Mapping antara ID SVG dan nama di database
        $regionMapping = [
            'Luwu Timur' => 'Luwu Timur',
            'Luwu Utara' => 'Luwu Utara', 
            'Toraja Utara' => 'Toraja Utara',
            'Luwu' => 'Luwu',
            'Sidenreng Rappang' => 'Sidenreng Rappang',
            'Pinrang' => 'Pinrang',
            'Enrekang' => 'Enrekang',
            'Wajo' => 'Wajo',
            'Soppeng' => 'Soppeng',
            'Bone' => 'Bone',
            'Pangkep' => 'Pangkep',  // Data di database menggunakan 'Pangkep'
            'Barru' => 'Barru',
            'Sinjai' => 'Sinjai',
            'Bulukumba' => 'Bulukumba',
            'Bantaeng' => 'Bantaeng',
            'Jeneponto' => 'Jeneponto',
            'Takalar' => 'Takalar',
            'Maros' => 'Maros',
            'Gowa' => 'Gowa',
            'Selayar' => 'Selayar',  // Data di database menggunakan 'Selayar'
            'Tana Toraja' => 'Tana Toraja',
            'Makassar' => 'Makassar',
            'Pare-pare' => 'Parepare',
            'Palopo' => 'Palopo'
        ];

        foreach ($svgRegions as $svgRegion) {
            // Tentukan nama daerah untuk query database
            $dbRegion = $regionMapping[$svgRegion] ?? $svgRegion;
            
            // Menghitung jumlah data untuk setiap jenis KIK berdasarkan daerah asal
            $ebtCount = EbtModels::where('daerah_asal', $dbRegion)->count();
            $iaCount = IaModels::where('daerah_asal', $dbRegion)->count();
            $ptCount = PtModels::where('daerah_asal', $dbRegion)->count();
            $sdgCount = Sdg::where('daerah_asal', $dbRegion)->count();
            $pigCount = PigModels::where('daerah_asal', $dbRegion)->count();
            $igCount = IndikasiGeografis::where('daerah_asal', $dbRegion)->count();

            // Total untuk daerah tersebut
            $total = $ebtCount + $iaCount + $ptCount + $sdgCount + $pigCount + $igCount;

            // Menambahkan semua daerah (termasuk yang tidak memiliki data)
            $regionStats[$svgRegion] = [
                'name' => $svgRegion,
                'description' => $this->getRegionDescription($svgRegion),
                'ebt' => $ebtCount,
                'pt' => $ptCount,
                'ig' => $igCount,
                'sdg' => $sdgCount,
                'pig' => $pigCount,
                'ia' => $iaCount,
                'total' => $total,
                'icon' => $this->getRegionIcon($svgRegion)
            ];
        }

        return $regionStats;
    }

    /**
     * Mendapatkan deskripsi untuk setiap daerah
     */
    private function getRegionDescription($region)
    {
        $descriptions = [
            'Luwu Timur' => 'Kaya akan ekspresi budaya tradisional dan pengetahuan lokal',
            'Luwu Utara' => 'Memiliki kekayaan intelektual komunal yang beragam',
            'Toraja Utara' => 'Kawasan penghasil kopi Toraja yang terkenal',
            'Luwu' => 'Wilayah penghasil kakao dan kelapa berkualitas tinggi',
            'Sidenreng Rappang' => 'Daerah penghasil beras dan jagung unggulan',
            'Pinrang' => 'Wilayah penghasil beras dan tebu berkualitas',
            'Enrekang' => 'Kawasan penghasil kopi dan kakao',
            'Wajo' => 'Daerah penghasil beras dan jagung',
            'Bone' => 'Wilayah penghasil beras dan jagung',
            'Pangkep' => 'Kawasan penghasil kelapa dan ikan',
            'Barru' => 'Daerah penghasil beras dan jagung',
            'Sinjai' => 'Wilayah penghasil beras dan jagung',
            'Bulukumba' => 'Kawasan penghasil kelapa dan ikan',
            'Bantaeng' => 'Daerah penghasil beras dan jagung',
            'Jeneponto' => 'Wilayah penghasil kelapa dan jagung',
            'Takalar' => 'Kawasan penghasil beras dan jagung',
            'Maros' => 'Daerah penghasil beras dan jagung',
            'Gowa' => 'Wilayah penghasil beras dan jagung',
            'Selayar' => 'Kawasan penghasil kelapa dan ikan',
            'Tana Toraja' => 'Daerah penghasil kopi Toraja yang terkenal',
            'Makassar' => 'Ibu kota provinsi dengan berbagai produk unggulan',
            'Pare-pare' => 'Kota pelabuhan dengan produk perikanan',
            'Palopo' => 'Kota penghasil kakao dan kopi',
            'Soppeng' => 'Wilayah dengan kekayaan budaya yang beragam'
        ];

        return $descriptions[$region] ?? 'Wilayah dengan kekayaan intelektual yang perlu dikembangkan';
    }

    /**
     * Mendapatkan icon untuk setiap daerah
     */
    private function getRegionIcon($region)
    {
        $icons = [
            'Luwu Timur' => '🏛️',
            'Luwu Utara' => '🌿',
            'Toraja Utara' => '☕',
            'Luwu' => '🌴',
            'Sidenreng Rappang' => '🌾',
            'Pinrang' => '🎋',
            'Enrekang' => '🌱',
            'Wajo' => '🌾',
            'Bone' => '🌾',
            'Pangkep' => '🏝️',
            'Barru' => '🌾',
            'Sinjai' => '🌾',
            'Bulukumba' => '🌊',
            'Bantaeng' => '🌾',
            'Jeneponto' => '🌴',
            'Takalar' => '🌾',
            'Maros' => '🌾',
            'Gowa' => '🌾',
            'Selayar' => '🏝️',
            'Tana Toraja' => '☕',
            'Makassar' => '🏙️',
            'Pare-pare' => '🚢',
            'Palopo' => '🌱',
            'Soppeng' => '🏛️'
        ];

        return $icons[$region] ?? '📍';
    }

    public function getRegionData(Request $request)
    {
        $region = $request->get('region');
        
        if (!$region) {
            return redirect('/')->with('error', 'Parameter kabupaten tidak ditemukan');
        }
        
        // Mapping antara ID SVG map dan nama kabupaten di database
        $regionMapping = [
            'Luwu Timur' => 'Luwu Timur',
            'Luwu Utara' => 'Luwu Utara', 
            'Toraja Utara' => 'Toraja Utara',
            'Luwu' => 'Luwu',
            'Sidenreng Rappang' => 'Sidenreng Rappang',
            'Pinrang' => 'Pinrang',
            'Enrekang' => 'Enrekang',
            'Wajo' => 'Wajo',
            'Soppeng' => 'Soppeng',
            'Bone' => 'Bone',
            'Pangkep' => 'Pangkep',  // Data di database menggunakan 'Pangkep'
            'Barru' => 'Barru',
            'Sinjai' => 'Sinjai',
            'Bulukumba' => 'Bulukumba',
            'Bantaeng' => 'Bantaeng',
            'Jeneponto' => 'Jeneponto',
            'Takalar' => 'Takalar',
            'Maros' => 'Maros',
            'Gowa' => 'Gowa',
            'Selayar' => 'Selayar',  // Data di database menggunakan 'Selayar'
            'Tana Toraja' => 'Tana Toraja',
            'Makassar' => 'Makassar',
            'Pare-pare' => 'Parepare',
            'Palopo' => 'Palopo'
        ];
        
        // Konversi nama region dari SVG ke nama database
        $dbRegionName = $regionMapping[$region] ?? $region;
        
        // Debug: Log parameter yang diterima
        \Log::info('Region data request', [
            'original_region' => $region,
            'mapped_region' => $dbRegionName,
            'request_all' => $request->all()
        ]);
        
        // Ambil data dari database berdasarkan kabupaten yang sudah dimapping
        $ebtResults = EbtModels::where('daerah_asal', $dbRegionName)->get();
        $ptResults = PtModels::where('daerah_asal', $dbRegionName)->get();
        $igResults = IndikasiGeografis::where('daerah_asal', $dbRegionName)->get();
        $sdgResults = Sdg::where('daerah_asal', $dbRegionName)->get();
        $pigResults = PigModels::where('daerah_asal', $dbRegionName)->get();
        $iaResults = IaModels::where('daerah_asal', $dbRegionName)->get();

        // Debug: Log hasil query
        \Log::info('Query results', [
            'ebt_count' => $ebtResults->count(),
            'pt_count' => $ptResults->count(),
            'ig_count' => $igResults->count(),
            'sdg_count' => $sdgResults->count(),
            'pig_count' => $pigResults->count(),
            'ia_count' => $iaResults->count(),
            'ebt_sample' => $ebtResults->take(3)->pluck('daerah_asal', 'id')->toArray(),
            'pt_sample' => $ptResults->take(3)->pluck('daerah_asal', 'id')->toArray(),
            'ig_sample' => $igResults->take(3)->pluck('daerah_asal', 'id')->toArray(),
        ]);

        // Gabungkan semua hasil untuk tab "Semua"
        $allResults = collect();
        
        // Tambahkan data EBT
        foreach ($ebtResults as $item) {
            $allResults->push((object) [
                'id' => $item->id,
                'judul' => $item->judul,
                'deskripsi' => $item->deskripsi,
                'gambar' => $item->gambar,
                'created_at' => $item->created_at,
                'category_name' => 'Ekspresi Budaya Tradisional',
                'view_url' => route('ebt.show', $item->id)
            ]);
        }
        
        // Tambahkan data PT
        foreach ($ptResults as $item) {
            $allResults->push((object) [
                'id' => $item->id,
                'judul' => $item->judul,
                'deskripsi' => $item->deskripsi,
                'gambar' => $item->gambar,
                'created_at' => $item->created_at,
                'category_name' => 'Pengetahuan Tradisional',
                'view_url' => route('pt.show', $item->id)
            ]);
        }
        
        // Tambahkan data IG
        foreach ($igResults as $item) {
            $allResults->push((object) [
                'id' => $item->id,
                'nama' => $item->nama,
                'keterangan' => $item->keterangan,
                'gambar' => $item->logo,
                'created_at' => $item->created_at,
                'category_name' => 'Indikasi Geografis',
                'view_url' => route('ig.show', $item->id)
            ]);
        }
        
        // Tambahkan data SDG
        foreach ($sdgResults as $item) {
            $allResults->push((object) [
                'id' => $item->id,
                'judul' => $item->judul,
                'deskripsi' => $item->deskripsi,
                'gambar' => $item->gambar,
                'created_at' => $item->created_at,
                'category_name' => 'Sumber Daya Genetik',
                'view_url' => route('sdg.show', $item->id)
            ]);
        }
        
        // Tambahkan data PIG
        foreach ($pigResults as $item) {
            $allResults->push((object) [
                'id' => $item->id,
                'judul' => $item->judul,
                'deskripsi' => $item->deskripsi,
                'gambar' => $item->gambar,
                'created_at' => $item->created_at,
                'category_name' => 'Potensi Indikasi Geografis',
                'view_url' => route('pig.show', $item->id)
            ]);
        }
        
        // Tambahkan data IA
        foreach ($iaResults as $item) {
            $allResults->push((object) [
                'id' => $item->id,
                'judul' => $item->judul,
                'deskripsi' => $item->deskripsi,
                'gambar' => $item->gambar,
                'created_at' => $item->created_at,
                'category_name' => 'Indikasi Asal',
                'view_url' => route('ia.show', $item->id)
            ]);
        }

        // Hitung statistik
        $stats = [
            'ebt' => $ebtResults->count(),
            'pt' => $ptResults->count(),
            'ig' => $igResults->count(),
            'sdg' => $sdgResults->count(),
            'pig' => $pigResults->count(),
            'ia' => $iaResults->count()
        ];
        
        $totalResults = $allResults->count();

        // Jika request summary (AJAX), balas JSON
        if ($request->has('summary')) {
            return response()->json([
                'region' => $region,
                'dbRegionName' => $dbRegionName,
                'stats' => $stats,
                'totalResults' => $totalResults
            ]);
        }

        return view('region-data', compact(
            'region',
            'dbRegionName',
            'allResults',
            'ebtResults',
            'ptResults', 
            'igResults',
            'sdgResults',
            'pigResults',
            'iaResults',
            'stats',
            'totalResults'
        ));
    }
} 