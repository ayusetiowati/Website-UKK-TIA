<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // TOTAL semua pengaduan
        $totalPengaduan = Aspirasi::count();

        // STATUS pengaduan
        $pengaduanMenunggu = Aspirasi::where('status', 'menunggu')->count();
        $pengaduanProses   = Aspirasi::where('status', 'proses')->count();
        $pengaduanSelesai  = Aspirasi::where('status', 'selesai')->count();

        // JUMLAH pengaduan hari ini
        $pengaduanHariIni = Aspirasi::whereDate(
            'tanggal_aspirasi',
            Carbon::today()
        )->count();

        // LIST pengaduan terbaru hari ini (max 5)
        $pengaduanTerbaru = Aspirasi::with(['input.siswa', 'kategori'])
            ->whereDate('tanggal_aspirasi', Carbon::today())
            ->orderBy('tanggal_aspirasi', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPengaduan',
            'pengaduanMenunggu',
            'pengaduanProses',
            'pengaduanSelesai',
            'pengaduanHariIni',
            'pengaduanTerbaru'
        ));
    }
}
