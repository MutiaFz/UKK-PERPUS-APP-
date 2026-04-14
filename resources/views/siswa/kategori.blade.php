@extends('layouts.siswa')

@section('title', 'Kategori Buku')

@section('content')

{{-- CEK STATUS PEMINJAMAN SISWA DI AWAL --}}
@php
    $userId = Auth::id();
    
    // Cek apakah ada buku telat
    $isBlocked = \App\Models\Peminjaman::where('user_id', $userId)
        ->where('status', 'dipinjam')
        ->where('tanggal_rencana_kembali', '<', \Carbon\Carbon::now()->startOfDay())
        ->exists();

    // Cek limit buku
    $jumlahPinjamanAktif = \App\Models\Peminjaman::where('user_id', $userId)
        ->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
        ->count();
    $isLimitReached = $jumlahPinjamanAktif >= 3;
@endphp

<div class="card-custom">
    <div class="row mb-4 align-items-center">
        <div class="col-md-4">
            <h3 class="section-title mb-0">Eksplorasi Buku</h3>
        </div>
        
        <div class="col-md-8">
            <form action="{{ route('siswa.kategori') }}" method="GET" class="row g-2 justify-content-end">
                <div class="col-md-5">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control rounded-pill-start border-dark" placeholder="Cari judul buku..." value="{{ request('search') }}">
                        <button class="btn btn-navy text-white rounded-pill-end border-dark" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select rounded-pill border-dark fw-bold" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->nama_kategori }}" {{ request('kategori') == $cat->nama_kategori ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    {{-- ALERT JIKA SISWA DIBLOKIR ATAU LIMIT HABIS --}}
    @if($isBlocked)
        <div class="alert alert-danger shadow-sm border-dark mb-4 fw-bold">
            <i class="fas fa-lock me-2"></i> PERHATIAN: Fitur peminjaman dikunci sementara karena kamu memiliki buku yang terlambat dikembalikan.
        </div>
    @elseif($isLimitReached)
        <div class="alert alert-warning shadow-sm border-dark mb-4 fw-bold">
            <i class="fas fa-exclamation-triangle me-2"></i> INFO: Kamu telah mencapai batas maksimal peminjaman (3 Buku). Kembalikan buku lama untuk meminjam buku baru.
        </div>
    @endif

    <div class="row g-4">
        @forelse($buku as $item)
            <div class="col-md-3 col-6">
                <div class="book-card shadow-sm p-3 border rounded h-100">
                    <img src="{{ $item->cover_image ? asset('storage/' . $item->cover_image) : 'https://via.placeholder.com/400x600?text=No+Cover' }}" 
                        class="book-cover rounded mb-3 w-100" style="height: 200px; object-fit: cover;" alt="Buku">

                    <span class="badge bg-navy text-white mb-2">{{ $item->kategori->nama_kategori ?? 'Umum' }}</span>
                    
                    <h6 class="fw-bold mb-1 text-truncate" title="{{ $item->judul }}">{{ $item->judul }}</h6>
                    
                    @if($item->stok > 0)
                        <p class="small text-muted mb-3">Tersedia: {{ $item->stok }} Buku</p>
                        
                        {{-- Logika Tombol Dimatikan Jika Blokir/Limit --}}
                        @if($isBlocked || $isLimitReached)
                            <button class="btn btn-sm btn-secondary w-100 border-dark" disabled style="cursor: not-allowed;">
                                <i class="fas fa-ban"></i> Akses Ditutup
                            </button>
                        @else
                            <form action="{{ route('siswa.storePeminjaman') }}" method="POST">
                                @csrf
                                <input type="hidden" name="buku_id" value="{{ $item->id }}">
                                <button type="submit" class="btn btn-sm btn-navy text-white w-100">
                                    <i class="fas fa-hand-holding-box"></i> Pinjam Buku
                                </button>
                            </form>
                        @endif

                    @else
                        <p class="small text-danger fw-bold mb-3">Sedang Kosong</p>
                        <button class="btn btn-sm btn-danger w-100 border-dark" disabled>Kosong</button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">Buku tidak ditemukan. Coba kata kunci lain!</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    .btn-navy { background-color: #1B2F58; }
    .bg-navy { background-color: #1B2F58 !important; }
    .rounded-pill-start { border-radius: 50px 0 0 50px !important; }
    .rounded-pill-end { border-radius: 0 50px 50px 0 !important; }
    .book-card { transition: 0.3s; background: white; }
    .book-card:hover { transform: translateY(-5px); }
</style>

<script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

{{-- SweetAlert2 Notifikasi --}}
@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 1800
        })
    </script>
@endif

@if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            showConfirmButton: true
        })
    </script>
@endif
@endsection