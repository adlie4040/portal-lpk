<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $stats = [
            'total'    => Siswa::count(),
            'new'      => Siswa::whereMonth('created_at', now()->month)->count(),
            'active'   => Siswa::where('status', 'Aktif')->count(),
            'rejected' => Siswa::where('status', 'Ditolak')->count(),
        ];

        // Grafik 12 bulan
        $chartMonths = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        $chartSeries = [];

        for ($m = 1; $m <= 12; $m++) {
            $chartSeries[] = Siswa::whereMonth('created_at', $m)->count();
        }

        // Donut status
        $donutData = Siswa::select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total','status')
            ->toArray();

        // Pastikan status yang tidak muncul = 0
        $allStatuses = Siswa::select('status')->distinct()->pluck('status')->toArray();
        foreach ($allStatuses as $status) {
            if (!isset($donutData[$status])) {
                $donutData[$status] = 0;
            }
        }
        ksort($donutData);

        // Recent
        $recent = Siswa::orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($s) {
                $s->tanggal_daftar_formatted = optional($s->tanggal_daftar)->format('d-m-Y');
                return $s;
            });

        return view('admin.dashboard', compact(
            'stats',
            'chartMonths',
            'chartSeries',
            'donutData',
            'recent'
        ));
    }
}
