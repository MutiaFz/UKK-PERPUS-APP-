<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. Pastikan user sudah login terlebih dahulu
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Cek apakah role user sesuai dengan role yang diminta di route
        if (Auth::user()->role === $role) {
            // Jika sesuai, biarkan masuk
            return $next($request);
        }

        // 3. Jika role tidak sesuai (misal: Siswa mencoba masuk rute Admin)
        // Kembalikan ke halaman sebelumnya dengan pesan error
        return redirect()->back()->with('error', 'Maaf, Anda tidak memiliki hak akses ke halaman tersebut.');
    }
}