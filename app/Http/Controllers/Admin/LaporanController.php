<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Tampilkan laporan aspirasi
     */
    public function index()
    {
        $aspirasi = Aspirasi::with([
                'input.siswa',
                'kategori',
                'feedback.siswa' // 🔥 WAJIB karena feedback banyak
            ])
            ->whereIn('status', ['menunggu', 'proses', 'selesai'])
            ->orderBy('id_aspirasi', 'desc')
            ->get();

        return view('admin.laporan', compact('aspirasi'));
    }

    /**
     * Export laporan ke PDF
     */
    public function exportPdf()
    {
        $aspirasi = Aspirasi::with([
                'input.siswa',
                'kategori',
                'feedback.siswa' // 🔥 WAJIB
            ])
            ->whereIn('status', ['menunggu', 'proses', 'selesai'])
            ->orderBy('id_aspirasi', 'desc')
            ->get();

        $pdf = Pdf::loadView('admin.laporan_pdf', compact('aspirasi'))
                    ->setPaper('A4', 'portrait');

        return $pdf->download('laporan-aspirasi.pdf');
    }
}
