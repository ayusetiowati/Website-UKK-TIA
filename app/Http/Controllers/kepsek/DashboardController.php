<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard untuk kepala sekolah
     */
    public function index()
    {
        // Total semua pengaduan
        $totalPengaduan = Aspirasi::count();

        // Berdasarkan status
        $pengaduanProses  = Aspirasi::where('status', 'proses')->count();
        $pengaduanSelesai = Aspirasi::where('status', 'selesai')->count();

        // Pengaduan hari ini (filter by tanggal_aspirasi)
        $pengaduanHariIni = Aspirasi::whereDate('tanggal_aspirasi', Carbon::today())->count();

        // Pengaduan terbaru hari ini (limit 5)
        $pengaduanTerbaru = Aspirasi::with(['input.siswa', 'kategori'])
            ->whereDate('tanggal_aspirasi', Carbon::today())
            ->orderBy('tanggal_aspirasi', 'desc')
            ->limit(5)
            ->get();

        return view('kepsek.dashboard', compact(
            'totalPengaduan',
            'pengaduanProses',
            'pengaduanSelesai',
            'pengaduanHariIni',
            'pengaduanTerbaru'
        ));
    }
}
