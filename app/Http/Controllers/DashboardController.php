<?php

namespace App\Http\Controllers;

use App\Models\Laporan;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik kartu dashboard — disesuaikan status & jenis laporan baru
        $totalBarang        = Laporan::count();
        $barangHilang       = Laporan::where('status', 'Hilang')->count();
        $barangDitemukan    = Laporan::where('status', 'Ditemukan')->count();
        $barangBelumDiambil = Laporan::where('status', 'Dicocokkan')->count();
        $barangSelesai      = Laporan::where('status', 'Selesai')->count();

        // 5 laporan terbaru — relasi diganti dari mahasiswa ke user
        $laporanTerbaru = Laporan::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'barangHilang',
            'barangDitemukan',
            'barangBelumDiambil',
            'barangSelesai',
            'laporanTerbaru'
        ));
    }
}