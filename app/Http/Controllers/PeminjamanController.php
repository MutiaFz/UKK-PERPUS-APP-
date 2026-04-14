<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; 

class PeminjamanController extends Controller
{
    public function index() {

        $data = array(
            'title'         => 'Transaksi Peminjaman',
            'menuTransaksi' => 'active',
        );
        
        $peminjamans = Peminjaman::orderBy('created_at', 'desc')->get();
        return view('admin.transaksi.index',$data)->with('peminjaman', $peminjamans);
    }

    public function create() {
        $users = User::where('role', 'siswa')->get();
        
        $bukus = Buku::where('stok', '>', 0)->get();

        return view('admin.transaksi.create', compact('users', 'bukus'));
    }

    public function store(Request $request) {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ], [
            'tanggal_rencana_kembali.after_or_equal' => 'Tenggat kembali tidak boleh kurang dari tanggal pinjam.'
        ]);

        $userId = $request->user_id;
        $bukuId = $request->buku_id;

        $cekBukuSama = \App\Models\Peminjaman::where('user_id', $userId)
            ->where('buku_id', $bukuId)
            ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
            ->exists();

        if ($cekBukuSama) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal! Siswa ini masih meminjam judul buku yang sama.');
        }

        $jumlahPinjamanAktif = \App\Models\Peminjaman::where('user_id', $userId)
            ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
            ->count();

        if ($jumlahPinjamanAktif >= 3) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal! Siswa telah mencapai batas maksimal peminjaman (3 Buku).');
        }

        $adaPinjamanTelat = \App\Models\Peminjaman::where('user_id', $userId)
            ->where('status', 'dipinjam')
            ->where('tanggal_rencana_kembali', '<', \Carbon\Carbon::now()->startOfDay())
            ->exists();

        if ($adaPinjamanTelat) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'DIBLOKIR! Siswa memiliki buku yang terlambat dikembalikan. Harap kembalikan buku tersebut terlebih dahulu.');
        }

        DB::transaction(function () use ($request) {
            $kodeTrx = 'TRX-' . date('Ymd') . '-' . rand(100, 999);

            $buku = \App\Models\Buku::findOrFail($request->buku_id);
            
            if ($buku->stok < 1) {
                throw new \Exception("Stok buku ini sedang kosong!");
            }
            
            $buku->decrement('stok');

            \App\Models\Peminjaman::create([
                'kode_transaksi' => $kodeTrx,
                'user_id' => $request->user_id,
                'buku_id' => $request->buku_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_rencana_kembali' => $request->tanggal_rencana_kembali,
                'status' => 'dipinjam', 
                'denda' => 0,
            ]);
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi Peminjaman Berhasil Ditambahkan!');
    }

    public function edit($id) {
        $peminjaman = Peminjaman::findOrFail($id);
        $users = User::where('role', 'siswa')->get(); 
        $bukus = Buku::all(); 

        return view('admin.transaksi.edit', compact('peminjaman', 'users', 'bukus'));
    }

    public function update(Request $request, $id) {
        $peminjaman = Peminjaman::findOrFail($id);

        $request->validate([
            'status' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_rencana_kembali' => 'required|date',
            'denda' => 'nullable|numeric'
        ]);

        DB::transaction(function () use ($request, $peminjaman) {
            $statusLama = $peminjaman->status;
            $statusBaru = $request->status;
            $peminjaman->tanggal_pinjam = $request->tanggal_pinjam;
            $peminjaman->tanggal_rencana_kembali = $request->tanggal_rencana_kembali;

            if ($statusBaru == 'kembali' && $statusLama != 'kembali') {
                $peminjaman->buku->increment('stok');
                $peminjaman->tanggal_kembali_aktual = now();

                if (!$request->filled('denda') || $request->denda == 0) {
                    $deadline = \Carbon\Carbon::parse($request->tanggal_rencana_kembali);
                    $aktual = \Carbon\Carbon::now();
                    if ($aktual->gt($deadline)) {
                        $peminjaman->denda = $deadline->diffInDays($aktual) * 1000;
                    }
                } else {
                    $peminjaman->denda = $request->denda;
                }
            }

            if ($statusBaru == 'hilang' && $statusLama != 'hilang') {

                if (!$request->filled('denda') || $request->denda == 0) {
                    $peminjaman->denda = 50000; 
                } else {
                    $peminjaman->denda = $request->denda;
                }
            }

            if ($statusBaru == 'dipinjam' && ($statusLama == 'kembali' || $statusLama == 'hilang')) {
                if ($statusLama == 'kembali') {
                    $peminjaman->buku->decrement('stok');
                }

                $peminjaman->denda = 0;
                $peminjaman->tanggal_kembali_aktual = null;
            }

            $peminjaman->status = $statusBaru;
            $peminjaman->save();
        });

        return redirect()->route('transaksi.index')->with('success', 'Status Transaksi diperbarui!');
    }

    public function destroy($id) {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status == 'dipinjam') {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    public function kembalikanBuku(Request $request, $id) {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status === 'kembali') {
            return back()->with('error', 'Buku ini sudah dikembalikan sebelumnya!');
        }

        $tglKembali = Carbon::now();
        $deadline = Carbon::parse($peminjaman->tanggal_rencana_kembali);
        $denda = 0; 

        if ($tglKembali->gt($deadline)) {
            $selisihHari = $deadline->diffInDays($tglKembali);
            $denda = $selisihHari * 1000; 
        }

        $peminjaman->update([
            'status' => 'kembali',
            'tanggal_kembali_aktual' => $tglKembali, 
            'denda' => $denda 
        ]);

        $buku = Buku::findOrFail($peminjaman->buku_id);
        $buku->increment('stok'); 

        return back()->with('success', 'Buku berhasil dikembalikan dan stok/denda telah diperbarui!');
    }
}