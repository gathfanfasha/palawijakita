<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Ini fungsi bawaan Laravel untuk urusan Login

class AuthController extends Controller
{
    // Fungsi ini dipanggil saat tombol "Sign in" diklik
    public function login(Request $request)
    {
        // 1. Validasi: Pastikan email dan password tidak boleh kosong
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required'],
        ]);

      
        // Laravel otomatis nyari email ini di database dan mencocokkan passwordnya
        if (Auth::attempt($credentials)) {
            
            // 3. Kalau Berhasil: Buat sesi baru (biar aman dari hacker)
            $request->session()->regenerate();

            // 4. Buka pintu ke halaman Dashboard
            return redirect()->intended('/dashboard');
        }

        // 5. Kalau Gagal: Tendang balik ke halaman login dan kasih pesan error
        return back()->withErrors([
            'email' => 'Email atau password salah, Broku!',
        ]);
    }

    // Fungsi untuk Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}