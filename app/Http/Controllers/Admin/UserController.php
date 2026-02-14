<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.pengguna', [
            'users'  => User::all(),
            'siswas' => Siswa::all(),
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'username' => 'required|unique:user,username',
            'password' => 'required|min:6',
            'nama'     => 'required',
            'role'     => 'required|in:siswa,admin,kepsek',
        ];

        if ($request->role === 'siswa') {
            $rules['nisn'] = 'required|exists:siswa,nisn';
        }

        $data = $request->validate($rules);

        User::create([
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'nama'     => $data['nama'],
            'role'     => $data['role'],
            'nisn'     => $data['role'] === 'siswa' ? $data['nisn'] : null,
        ]);

        return redirect()->route('admin.pengguna')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $user = User::where('id_user', $id)->firstOrFail();

        $rules = [
            'username' => 'required|unique:user,username,' . $id . ',id_user',
            'nama'     => 'required',
            'role'     => 'required|in:siswa,admin,kepsek',
            'password' => 'nullable|min:6',
        ];

        if ($request->role === 'siswa') {
            $rules['nisn'] = 'required|exists:siswa,nisn';
        }

        $data = $request->validate($rules);

        $user->username = $data['username'];
        $user->nama     = $data['nama'];
        $user->role     = $data['role'];
        $user->nisn     = $data['role'] === 'siswa' ? $data['nisn'] : null;

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('admin.pengguna')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        User::where('id_user', $id)->delete();

        return redirect()->route('admin.pengguna')
            ->with('success', 'Data berhasil dihapus');
    }
}
