<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Tampilkan laporan aspirasi untuk kepala sekolah
     */
    public function index()
    {
        $aspirasi = Aspirasi::with([
                'input.siswa',
                'kategori',
                'feedback.siswa'
            ])
            ->whereIn('status', ['menunggu', 'proses', 'selesai'])
            ->orderBy('id_aspirasi', 'desc')
            ->get();

        return view('kepsek.laporan', compact('aspirasi'));
    }

    /**
     * Export laporan ke PDF untuk kepala sekolah
     */
    public function exportPdf()
    {
        $aspirasi = Aspirasi::with([
                'input.siswa',
                'kategori',
                'feedback.siswa'
            ])
            ->whereIn('status', ['menunggu', 'proses', 'selesai'])
            ->orderBy('id_aspirasi', 'desc')
            ->get();

        $pdf = Pdf::loadView('kepsek.laporan_pdf', compact('aspirasi'))
                    ->setPaper('A4', 'portrait');

        return $pdf->download('laporan-aspirasi-kepsek.pdf');
    }
}
