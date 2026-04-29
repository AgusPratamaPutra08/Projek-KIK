<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PigModels;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Berita;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil jumlah data dari setiap tabel
        $ebt = DB::table('ebt')->count();
        $pt = DB::table('pt')->count();
        $sdg = DB::table('sdg')->count();
        $ia = DB::table('ia')->count();
        $pig = DB::table('pig')->count();
        $ig = DB::table('indikasi_geografis')->count();

        // Ambil 5 data terbaru dari setiap tabel
        $recent_ebt = DB::table('ebt')->orderBy('created_at', 'desc')->take(5)->get();
        $recent_pt = DB::table('pt')->orderBy('created_at', 'desc')->take(5)->get();
        $recent_sdg = DB::table('sdg')->orderBy('created_at', 'desc')->take(5)->get();
        $recent_ia = DB::table('ia')->orderBy('created_at', 'desc')->take(5)->get();
        $recent_pig = PigModels::latest()->take(5)->get();
        $recent_ig = DB::table('indikasi_geografis')->orderBy('created_at', 'desc')->take(5)->get();
        $recent_berita = Berita::orderBy('tanggal_berita', 'desc')->take(5)->get();

        // Statistik bulanan
        $currentYear = date('Y');
        $months = array_map(function($m) {
            return date('F', mktime(0, 0, 0, $m, 1));
        }, range(1, 12));

        // Statistik bulanan untuk setiap jenis
        $monthly_stats = [
            'ebt' => $this->getMonthlyStats('ebt'),
            'pt' => $this->getMonthlyStats('pt'),
            'sdg' => $this->getMonthlyStats('sdg'),
            'ia' => $this->getMonthlyStats('ia'),
            'pig' => $this->getMonthlyStats('pig'),
            'ig'  => $this->getMonthlyStats('indikasi_geografis'),
        ];

        return view('admin.dashboard', compact(
            'ebt', 'pt', 'sdg', 'ia', 'pig', 'ig',
            'recent_ebt',
            'recent_pt', 'recent_sdg', 'recent_ia', 'recent_pig', 'recent_ig',
            'recent_berita',
            'months', 'monthly_stats'
        ));
    }

    private function getMonthlyStats($table)
    {
        $raw = DB::table($table)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Pastikan semua bulan ada (1-12)
        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $result[$i] = isset($raw[$i]) ? $raw[$i] : 0;
        }
        return $result;
    }

    private function getMonthlyStatsForModel($modelClass)
    {
        return $modelClass::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();
    }

    public function realtime()
    {
        $currentYear = date('Y');
        $currentMonth = date('m');

        $data = [
            'ebt' => DB::table('ebt')->whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $currentMonth)
                ->count(),
            'ig' => DB::table('indikasi_geografis')->whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $currentMonth)
                ->count(),
        ];

        return response()->json($data);
    }
} 