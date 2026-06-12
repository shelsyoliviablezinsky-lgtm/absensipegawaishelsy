<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pegawai;

class AuthController extends Controller
{
    // Memproses Login Admin & Petugas (Menggunakan Username)
    public function loginAdminProcess(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Mencari pengguna di tabel users
        $user = User::where('username', $credentials['username'])->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();

            // Keduanya dialihkan ke rute /dashboard sesuai spesifikasi web.php
            return redirect()->route('dashboard')->with('success', 'Selamat datang kembali, ' . $user->nama);
        }

        return back()->withErrors([
            'username' => 'Username atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    // Memproses Login Pegawai (Menggunakan NIP)
    public function loginPegawaiProcess(Request $request)
    {
        $request->validate([
            'nip' => 'required|string',
            'password' => 'required|string', // Pada sistem production, password dihubungkan atau dibuatkan hash
        ]);

        // Simulasi pencarian entitas pegawai berdasarkan NIP
        $pegawai = Pegawai::where('nip', $request->nip)->first();

        // Catatan: Pastikan logika password pegawai sudah disesuaikan dengan struktur sistem autentikasi Anda
        if ($pegawai) {
            // Menyimpan informasi identitas pegawai ke dalam session aplikasi
            session([
                'is_pegawai' => true,
                'pegawai_id' => $pegawai->id,
                'pegawai_nama' => $pegawai->nama,
                'pegawai_nip' => $pegawai->nip
            ]);

            return redirect()->route('dashboardpegawai')->with('success', 'Selamat datang, ' . $pegawai->nama);
        }

        return back()->withErrors([
            'nip' => 'Nomor Induk Pegawai (NIP) tidak terdaftar.',
        ])->onlyInput('nip');
    }

    // Memproses Logout Semua Role
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('welcome');
    }
}