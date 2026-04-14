<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB; 

class AuthController extends Controller
{
    public function login() {
        return view('auth.login');
    }

    public function loginProses(Request $request) {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:8',
        ]);

        $credentials = [
            'email'    => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) { 
            $user = Auth::user();
            $rolePilihan = $request->role_pilihan; 

            if ($rolePilihan === 'admin' && $user->role !== 'admin') {
                Auth::logout();
                return redirect()->back()->with('error', 'Akses Ditolak! Ini bukan akun Admin.');
            }

            if ($rolePilihan === 'siswa' && $user->role !== 'siswa') {
                Auth::logout();
                return redirect()->back()->with('error', 'Akses Ditolak! Ini bukan akun Siswa.');
            }

            $request->session()->regenerate();
            
            if ($user->role === 'admin') {
                return redirect()->route('dashboard')->with('success', 'Selamat Datang Admin!');
            } else {
                return redirect()->route('siswa.dashboard')->with('success', 'Selamat Datang Siswa!');
            }
            
        } else {
            return redirect()->back()->with('error', 'Email atau Password salah.');
        }
    }

    public function logout() {
        Auth::logout();  
        return redirect()->route('login')->with('success', 'Anda Berhasil Logout');
    }

    public function register() {
        return view('auth.register'); 
    }

   public function registerProses(Request $request) {
        $request->validate([
            'name'       => 'required|string|min:3|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8|confirmed',
            'kelas'      => 'required|in:X RPL,X TKJ,X AKL,XI RPL,XI TKJ,XI AKL,XII RPL,XII TKJ,XII AKL',
            'no_telepon' => 'required|numeric|digits_between:10,13', 
            'alamat'     => 'required|string|min:10', 
        ],[
            'name.required'             => 'Nama lengkap wajib diisi!',
            'name.min'                  => 'Nama terlalu pendek (minimal 3 huruf).',
            'email.required'            => 'Alamat email wajib diisi!',
            'email.email'               => 'Format email tidak valid (harus pakai @).',
            'email.unique'              => 'Email ini sudah terdaftar, gunakan email lain!',
            'password.required'         => 'Password wajib diisi!',
            'password.min'              => 'Password terlalu pendek (minimal 8 karakter).',
            'password.confirmed'        => 'Konfirmasi password tidak cocok dengan password di atas.',
            'kelas.required'            => 'Kelas wajib diisi!',
            'no_telepon.required'       => 'Nomor telepon wajib diisi!',
            'no_telepon.numeric'        => 'Nomor telepon hanya boleh berisi angka!',
            'no_telepon.digits_between' => 'Nomor telepon tidak valid (harus antara 10 - 13 angka).',
            'alamat.required'           => 'Alamat lengkap wajib diisi!',
            'alamat.min'                => 'Tolong isi alamat dengan lebih detail (minimal 10 karakter).',
        ]);

        DB::beginTransaction();
        try {
            
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'siswa',
            ]);

            Anggota::create([
                'id_user'    => $user->id,
                'nama'       => $request->name,
                'kelas'      => $request->kelas,
                'no_telepon' => $request->no_telepon,
                'alamat'     => $request->alamat,
            ]);

            DB::commit();
            return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login menggunakan email dan password Anda.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}