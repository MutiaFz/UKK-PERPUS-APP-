<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman; 
use App\Models\Kategori; 
use App\Models\Buku;
use Illuminate\Support\Facades\Auth; 

class AnggotaController extends Controller
{
    public function index() {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $user = Auth::user();
        
        $listBukuDipinjam = Peminjaman::with('buku') 
                            ->where('user_id', $user->id)
                            ->whereIn('status', ['dipinjam', 'menunggu_persetujuan']) 
                            ->get();
                            
        $jumlahBukuDipinjam = $listBukuDipinjam->count(); 
        
        $totalDibaca = Peminjaman::where('user_id', $user->id) 
                            ->where('status', 'kembali')
                            ->count();

        $jumlahPelanggaran = Peminjaman::where('user_id', $user->id)->sum('denda');

        $data = array(
            'title'             => 'Dashboard Siswa',
            'siswa'             => $user, 
            'bukuDipinjam'      => $jumlahBukuDipinjam, 
            'totalDibaca'       => $totalDibaca, 
            'jumlahPelanggaran' => $jumlahPelanggaran, 
            'listBukuDipinjam'  => $listBukuDipinjam 
        );

        return view('siswa.dashboard', $data);
    }

    public function kategori(Request $request) {
        $search = $request->input('search');
        $categoryFilter = $request->input('kategori');

        $categories = Kategori::all(); 
        $query = Buku::with('kategori');

        if ($search) {
            $query->where('judul', 'like', "%{$search}%");
        }

        if ($categoryFilter) {
            $query->whereHas('kategori', function($q) use ($categoryFilter) {
                $q->where('nama_kategori', $categoryFilter);
            });
        }

        $buku = $query->get();

        return view('siswa.kategori', [
            'title' => 'Eksplorasi Buku',
            'buku' => $buku,
            'categories' => $categories,
            'selectedCategory' => $categoryFilter
        ]);
    }

    public function peminjaman() {
        $user = Auth::user();

        $dipinjam = Peminjaman::with('buku')
                            ->where('user_id', $user->id)
                            ->whereIn('status', ['menunggu_persetujuan', 'dipinjam'])
                            ->orderBy('created_at', 'desc') 
                            ->get();

        return view('siswa.peminjaman', [
            'title' => 'Peminjaman Aktif',
            'dipinjam' => $dipinjam
        ]);
    }

    public function storePeminjaman(Request $request) {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id' 
        ]);

        $userId = Auth::id();

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok < 1) {
            return back()->with('error', 'Maaf, buku ini baru saja dipinjam oleh siswa lain dan stoknya habis!');
        }

        $cekBuku = Peminjaman::where('user_id', $userId)
            ->where('buku_id', $request->buku_id)
            ->whereIn('status', ['menunggu_persetujuan', 'dipinjam'])
            ->first();

        if ($cekBuku) {
            return back()->with('error', 'Buku ini sedang kamu ajukan atau masih kamu pinjam!');
        }

        $jumlahPinjamanAktif = Peminjaman::where('user_id', $userId)
            ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
            ->count();

        if ($jumlahPinjamanAktif >= 3) {
            return back()->with('error', 'Gagal! Batas maksimal peminjaman kamu adalah 3 buku.');
        }

        $adaPinjamanTelat = Peminjaman::where('user_id', $userId)
            ->where('status', 'dipinjam')
            ->where('tanggal_rencana_kembali', '<', \Carbon\Carbon::now()->startOfDay())
            ->exists();

        if ($adaPinjamanTelat) {
            return back()->with('error', 'AKSES DITOLAK! Kamu memiliki buku yang terlambat dikembalikan. Silakan selesaikan dulu di perpustakaan.');
        }

        Peminjaman::create([
            'user_id' => $userId,
            'buku_id' => $request->buku_id,
            'status'  => 'menunggu_persetujuan',
            'kode_transaksi' => 'TRX-' . strtoupper(uniqid()),
            'tanggal_pinjam' => now(),
            'tanggal_rencana_kembali' => now()->addDays(7),
            'denda' => 0
        ]);

        $buku->decrement('stok');

        return redirect()->route('siswa.peminjaman')->with('success', 'Buku berhasil diajukan! Stok buku telah diamankan. Menunggu persetujuan admin.');
    }

    public function pengembalian() {
        $user = Auth::user();

        $riwayatPengembalian = Peminjaman::with('buku')
                            ->where('user_id', $user->id)
                            ->where('status', 'kembali') 
                            ->orderBy('updated_at', 'desc')
                            ->get();

        return view('siswa.pengembalian', [
            'title' => 'Riwayat Pengembalian',
            'riwayatPengembalian' => $riwayatPengembalian
        ]);
    }
}