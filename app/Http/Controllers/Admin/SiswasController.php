<?php

namespace App\Http\Controllers\Admin;
use App\Imports\SiswaImport; 
use Maatwebsite\Excel\Facades\Excel;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Models\Siswas;
use Illuminate\Http\Request;

class SiswasController extends Controller
{
    // =========================
    // TAMPIL DATA
    // =========================
    public function index()
    {
        $siswas = Siswas::all();
        return view('admin.siswa', compact('siswas'));
    }

    // =========================
    // SIMPAN DATA
    // =========================
    public function store(Request $request)
    {
        $data = $request->validate([
            'nisn'    => 'required|unique:siswa,nisn',
            'nama'    => 'required',
            'kelas'   => 'required',
            'jurusan' => 'required',
            'buat_user' => 'nullable'
        ]);

        // Simpan data siswa
        Siswas::create([
            'nisn'    => $request->nisn,
            'nama'    => $request->nama,
            'kelas'   => $request->kelas,
            'jurusan' => $request->jurusan,
        ]);

        // Jika dicentang buat user
        if ($request->has('buat_user')) {

    // Cek supaya tidak duplikat
    if (!User::where('username', $request->nama)->exists()) {

        User::create([
            'nama'     => $request->nama,          // sama dengan siswa
            'username' => $request->nama,          // sama dengan siswa
            'nisn'     => $request->nisn,
            'password' => Hash::make($request->nisn), // password = nisn
            'role'     => 'siswa'
        ]);
    }
}


        return redirect()
            ->route('admin.siswa')
            ->with('success', 'Data siswa berhasil ditambahkan');
    }

    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, $nisn)
    {
        $siswa = Siswas::where('nisn', $nisn)->firstOrFail();

        $data = $request->validate([
            'nama'    => 'required',
            'kelas'   => 'required',
            'jurusan' => 'required',
        ]);

        $siswa->update($data);

        return redirect()
            ->route('admin.siswa')
            ->with('success', 'Data siswa berhasil diperbarui');
    }

    // =========================
    // HAPUS DATA
    // =========================
    public function destroy($nisn)
    {
        Siswas::where('nisn', $nisn)->firstOrFail()->delete();

        return redirect()
            ->route('admin.siswa')
            ->with('success', 'Data siswa berhasil dihapus');
    }

    // =========================
    // IMPORT DATA
    // =========================
  public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,csv'
    ]);

    // Import siswa
    Excel::import(new SiswaImport, $request->file('file'));

    // Jika checkbox dicentang, buat user untuk semua siswa di file import
    if ($request->has('buat_user_import')) {

        // Ambil semua siswa yang ada di database (atau bisa filter sesuai file import)
        $siswas = Siswas::all();

        foreach ($siswas as $siswa) {
            // Cek supaya tidak duplikat di users
            if (!User::where('username', $siswa->nisn)->exists()) {
                User::create([
                    'nama'     => $siswa->nama,
                    'username' => $siswa->nisn,           // username = NISN
                    'nisn'     => $siswa->nisn,
                    'password' => Hash::make($siswa->nisn), // password = NISN
                    'role'     => 'siswa'
                ]);
            }
        }
    }

    return redirect()->route('admin.siswa')
                     ->with('success', 'Data siswa berhasil diimport!');
}

}
