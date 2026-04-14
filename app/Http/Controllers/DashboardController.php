<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index() {
        $data = array(
            'title'           => 'Dashboard',
            'menuDashboard'   => 'active',
            'totalBuku'       => Buku::count(),
            'totalUsers'      => User::where('role', 'admin')->count(), 
            'totalAnggota'    => User::where('role', 'siswa')->count(), 
            'totalPeminjaman' => Peminjaman::where('status', 'dipinjam')->count(),
        );

        return view('dashboard', $data);
    }
}