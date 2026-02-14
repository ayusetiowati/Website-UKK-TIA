<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi input login dan password
        $request->validate([
            'login'    => 'required', // username atau NISN
            'password' => 'required',
        ]);

        // Cari user berdasarkan username atau NISN
        $user = User::where('username', $request->login)
                    ->orWhere('nisn', $request->login)
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
        return redirect()->route('siswa')
        ->with('error', 'Username atau password salah')
        ->withInput();
}


        // Login manual pakai Auth
        Auth::login($user);

        // Regenerate session untuk keamanan
        $request->session()->regenerate();

        // Simpan info tambahan di session
        session([
            'login'   => true,
            'user_id' => $user->id_user,
            'role'    => $user->role,
            'nama'    => $user->nama,
        ]);

        // Redirect sesuai role
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'kepsek':
                return redirect()->route('kepsek.dashboard');
            case 'siswa':
                return redirect()->route('siswa');
            default:
                Auth::logout();
                return redirect()->route('siswa')
    ->with('error', 'Role tidak valid');

        }
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
