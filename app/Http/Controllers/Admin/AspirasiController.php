<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    /**
     * 1️⃣ List Aspirasi Menunggu
     */
    public function index()
    {
        $aspirasi = Aspirasi::with(['input.siswa', 'kategori', 'feedback'])
            ->where('status', 'menunggu')
            ->orderByDesc('id_aspirasi')
            ->get();

        return view('admin.aspirasi.list', [
            'aspirasi' => $aspirasi,
            'mode'     => 'list', // menunggu
        ]);
    }

    /**
     * 2️⃣ Umpan Balik (Hanya Proses)
     */
    public function umpanBalik()
    {
        $aspirasi = Aspirasi::with(['input.siswa', 'kategori', 'feedback'])
            ->where('status', 'proses')
            ->orderByDesc('id_aspirasi')
            ->get();

        return view('admin.aspirasi.list', [
            'aspirasi' => $aspirasi,
            'mode'     => 'umpan-balik', // proses
        ]);
    }

    /**
     * 3️⃣ Histori (Hanya Selesai)
     */
    public function histori()
    {
        $aspirasi = Aspirasi::with(['input.siswa', 'kategori', 'feedback'])
            ->where('status', 'selesai')
            ->orderByDesc('id_aspirasi')
            ->get();

        return view('admin.aspirasi.list', [
            'aspirasi' => $aspirasi,
            'mode'     => 'histori', // selesai
        ]);
    }

    /**
     * 4️⃣ Simpan Feedback / Umpan Balik
     */
    public function storeFeedback(Request $request, $id)
    {
        $request->validate([
            'umpanbalik' => 'required|string',
            'status'     => 'nullable|in:menunggu,proses,selesai',
        ]);

        $aspirasi = Aspirasi::with('input')->findOrFail($id);

        // Simpan feedback baru
        $aspirasi->feedback()->create([
    'isi'     => $request->umpanbalik,
    'user_id' => auth()->user()->id_user, // ✅
    'nisn'    => $aspirasi->input->nisn,
]);


        // Update status jika ada input status
        if ($request->status) {
            $aspirasi->status = $request->status;
            $aspirasi->save();
        }

        return redirect()->back()->with('success', 'Feedback berhasil disimpan.');
    }
}
