<?php

namespace App\Http\Controllers;

use App\Models\Input;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class SiswaController extends Controller
{
    /**
     * Landing page siswa
     */
    public function index()
    {
        // Ambil semua kategori untuk dropdown
        $kategori = Kategori::all();

        // Ambil semua aspirasi siswa beserta relasi input, kategori, feedback
        $aspirasi = Aspirasi::with([
                'input',
                'kategori',
                'feedback'
            ])
            ->orderBy('tanggal_aspirasi', 'desc')
            ->get();

        return view('siswa', compact('kategori', 'aspirasi'));
    }

    /**
     * Simpan pengaduan siswa
     */
    public function store(Request $request)
    {
        // Pastikan user login
        if (!Auth::check()) {
            return back()->withErrors(['error' => 'Login dulu sebelum mengirim pengaduan']);
        }

        $user = Auth::user();

        // Pastikan user punya NISN
        if (!$user->nisn) {
            return back()->withErrors(['error' => 'Akun ini tidak memiliki NISN']);
        }

        // Validasi input (DITAMBAH gambar)
        $request->validate([
            'id_kategori'   => 'required|exists:kategori,id',
            'lokasi'        => 'required|string|max:255',
            'keterangan'    => 'required|string',
            'tanggal_input' => 'required|date',
        ]);

        DB::beginTransaction();

        try {

            // =====================
            // SIMPAN KE TABEL INPUT
            // =====================
            $input = Input::create([
                'nisn'          => $user->nisn,
                'id_kategori'   => $request->id_kategori,
                'lokasi'        => $request->lokasi,
                'keterangan'    => $request->keterangan,
                'tanggal_input' => $request->tanggal_input,
            ]);

            // =====================
            // SIMPAN KE TABEL ASPIRASI
            // =====================
            Aspirasi::create([
                'id_input'         => $input->id,
                'id_kategori'      => $request->id_kategori,
                'id_user'          => $user->id_user,
                'tanggal_aspirasi' => Carbon::now(),
                'status'           => 'menunggu',
            ]);

            DB::commit();

            return back()->with('success', 'Pengaduan berhasil dikirim!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors([
                'error' => 'Gagal mengirim pengaduan: ' . $e->getMessage()
            ]);
        }
    }
}
