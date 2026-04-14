@extends('layouts.siswa')

@section('title', 'Dashboard Siswa')

@section('content')

<style>
    /* Style untuk Kartu Tanda Anggota (KTA) Anda */
    .text-navy { color: #1B2F58 !important; }
    .bg-navy { background-color: #1B2F58 !important; color: white; }
    .card-crud {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        overflow: hidden;
        background-color: #ffffff;
        transition: transform 0.2s;
    }
    .card-header-profile {
        background-color: #1B2F58;
        padding: 30px;
        text-align: center;
        color: white;
    }
    .avatar-circle {
        width: 100px;
        height: 100px;
        background-color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto -50px auto;
        border: 4px solid #f8f9fc;
        position: relative;
        z-index: 10;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .profile-name {
        margin-top: 60px;
        font-weight: 800;
        font-size: 1.4rem;
        color: #1B2F58;
    }
    .profile-role {
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        font-size: 0.8rem;
    }
    .section-title {
        font-weight: 700;
        color: #1B2F58;
        margin-bottom: 20px;
    }
</style>

{{-- HITUNG DENDA BERJALAN SECARA REAL-TIME --}}
@php
    $dendaRealTime = 0;
    // Kita asumsikan variabel $transaksiAktif dikirim dari controller 
    // atau kita ambil dari relasi user yang sedang login
    $pinjamanBermasalah = Auth::user()->peminjaman()->where('status', 'dipinjam')->get();

    foreach($pinjamanBermasalah as $p) {
        $tenggat = \Carbon\Carbon::parse($p->tanggal_rencana_kembali);
        $sekarang = \Carbon\Carbon::now();
        
        if($sekarang->gt($tenggat)) {
            $selisih = $tenggat->diffInDays($sekarang);
            $dendaRealTime += ($selisih * 1000);
        }
    }

    // Total denda adalah denda yang sudah permanen di DB + denda yang sedang berjalan
    $totalDendaTampil = $jumlahPelanggaran + $dendaRealTime;
@endphp

<div class="row align-items-center mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold mb-1">Halo, {{ $siswa->name }}! 👋</h2>
        <p class="text-muted fw-bold">Selamat datang di ruang baca digitalmu. Hari ini mau baca apa?</p>
    </div>
</div>

<div class="row g-4">
    
    <div class="col-lg-4 mb-4">
        <div class="card card-crud h-100">
            <div class="card-header-profile">
                <h6 class="m-0 font-weight-bold opacity-75">Kartu Tanda Anggota</h6>
            </div>
            
            <hr>

            <div class="avatar-circle bg-navy">
                <h2 class="mb-0 font-weight-bold text-white">
                    {{ strtoupper(substr($siswa->name, 0, 1)) }}
                </h2>
            </div>

            <div class="card-body text-center">
                <div class="profile-name">
                    {{ $siswa->name }}
                </div>
                
                <div class="mb-4 mt-2">
                    <span class="badge px-3 py-2 profile-role text-white" style="background-color: #1B2F58;">
                        {{ $siswa->role ?? 'Siswa' }}
                    </span>
                </div>

                <p class="text-muted small mb-4 font-weight-bold">
                    <i class="fas fa-envelope mr-1"></i> {{ $siswa->email }}
                </p>

                <hr>

                <div class="row text-center mt-3">
                    <div class="col-6 border-right">
                        <h5 class="font-weight-bold text-navy mb-0">{{ $bukuDipinjam }}</h5>
                        <small class="text-gray-500">Dipinjam</small>
                    </div>
                    <div class="col-6">
                        <h5 class="font-weight-bold text-navy mb-0">{{ $totalDibaca }}</h5>
                        <small class="text-gray-500">Total Selesai</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-crud h-100 p-4">
            <h4 class="section-title">Aktivitas Terkini</h4>
            
            @if($dendaRealTime > 0)
                <div class="alert alert-danger border-dark fw-bold" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> PERHATIAN: Kamu memiliki denda berjalan sebesar Rp {{ number_format($dendaRealTime, 0, ',', '.') }} karena keterlambatan. Segera kembalikan buku!
                </div>
            @elseif($bukuDipinjam > 0)
                <div class="alert alert-info border-dark fw-bold" role="alert">
                    <i class="fas fa-info-circle me-2"></i> Kamu sedang meminjam {{ $bukuDipinjam }} buku. Jangan lupa tenggat waktunya ya!
                </div>
            @else
                <div class="alert alert-success border-dark fw-bold" role="alert">
                    <i class="fas fa-check-circle me-2"></i> Semua aman! Kamu tidak punya tanggungan pinjaman buku saat ini.
                </div>
            @endif

            <div class="row mt-4 text-center g-3">
                <div class="col-6">
                    <div class="border border-dark rounded p-3 bg-light">
                        <h2 class="fw-bold text-primary mb-0">{{ $totalDibaca }}</h2>
                        <small class="fw-bold">Total Buku Dibaca</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="border border-dark rounded p-3 {{ $totalDendaTampil > 0 ? 'bg-light-danger' : 'bg-light' }}">
                        <h2 class="fw-bold {{ $totalDendaTampil > 0 ? 'text-danger' : 'text-success' }} mb-0">
                            {{ $totalDendaTampil > 0 ? 'Rp ' . number_format($totalDendaTampil, 0, ',', '.') : 'Rp 0' }}
                        </h2>
                        <small class="fw-bold">Total Denda {{ $dendaRealTime > 0 ? '(Termasuk Telat)' : '' }}</small>
                    </div>
                </div>
            </div>

            {{-- Info Tambahan Jika Ada Denda --}}
            @if($totalDendaTampil > 0)
            <div class="mt-4">
                <small class="text-muted italic">* Denda akan berhenti bertambah setelah buku fisik dikembalikan ke petugas perpustakaan.</small>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection