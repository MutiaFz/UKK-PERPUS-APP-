@extends('layouts.app')

@section('content')

<style>
    /* --- CSS Custom Navy Theme (Konsisten) --- */
    .card-crud {
        border: 2px solid #1B2F58;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        background-color: #ffffff;
        overflow: hidden;
    }
    .card-header-crud {
        background-color: #ffffff;
        border-bottom: 2px solid #1B2F58;
        color: #1B2F58;
        font-weight: 700;
        padding: 20px;
        font-size: 1.1rem;
    }
    .text-navy {
        color: #1B2F58 !important;
    }
    .bg-navy {
        background-color: #1B2F58;
    }
    .table-detail tr th {
        width: 30%;
        color: #555;
        font-weight: 600;
        border-top: none;
    }
    .table-detail tr td {
        color: #1B2F58;
        font-weight: 500;
        border-top: none;
    }
    .book-cover-wrapper {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        border: 4px solid #fff;
    }
</style>

<div class="container-fluid mb-5">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800" style="font-weight: bold; color: #1B2F58 !important;">
            <i class="fas fa-book-open mr-2"></i> Detail Buku
        </h1>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary shadow-sm" style="border-radius: 10px;">
            <i class="fas fa-arrow-left fa-sm text-white-50 mr-2"></i> Kembali
        </a>
    </div>

    <div class="card card-crud">
        <div class="card-header-crud d-flex justify-content-between align-items-center">
            <span>
                <i class="fas fa-info-circle mr-2"></i> Informasi Lengkap
            </span>
            
            <div>
                <a href="{{ route('buku.edit', $bukus->id) }}" class="btn btn-sm btn-warning text-white mr-1" title="Edit Buku">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                
                <div class="col-md-4 text-center mb-4">
                    <div class="book-cover-wrapper mx-auto" style="max-width: 300px;">
                        @if($bukus->cover_image)
                            <img src="{{ asset('storage/' . $bukus->cover_image) }}" 
                                 alt="{{ $bukus->judul }}" 
                                 class="img-fluid" 
                                 style="width: 100%; height: auto; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light" style="height: 400px; width: 100%;">
                                <div class="text-center text-muted">
                                    <i class="fas fa-image fa-4x mb-3"></i>
                                    <p>Tidak ada Cover</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mt-3">
                        <span class="badge badge-pill badge-primary px-3 py-2" style="background-color: #1B2F58;">
                            ISBN: {{ $bukus->isbn }}
                        </span>
                    </div>
                </div>

                <div class="col-md-8">
                    <h3 class="font-weight-bold text-navy mb-3">{{ $bukus->judul }}</h3>
                    
                    <table class="table table-detail table-borderless">
                        <tr>
                            <th><i class="fas fa-user mr-2 text-secondary"></i> Penulis</th>
                            <td>: {{ $bukus->penulis }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-tag mr-2 text-secondary"></i> Kategori</th>
                            <td>: 
                                <span class="badge badge-info">
                                    {{ $bukus->kategori->nama_kategori ?? 'Tidak Diketahui' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-calendar-alt mr-2 text-secondary"></i> Tahun Terbit</th>
                            <td>: {{ $bukus->tahun_terbit ? \Carbon\Carbon::parse($bukus->tahun_terbit)->format('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-boxes mr-2 text-secondary"></i> Stok Buku</th>
                            <td>: 
                                @if($bukus->stok > 5)
                                    <span class="badge badge-success px-2">Tersedia ({{ $bukus->stok }})</span>
                                @elseif($bukus->stok > 0)
                                    <span class="badge badge-warning text-white px-2">Hampir Habis ({{ $bukus->stok }})</span>
                                @else
                                    <span class="badge badge-danger px-2">Stok Habis</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-clock mr-2 text-secondary"></i> Diinput Pada</th>
                            <td>: {{ $bukus->created_at->format('d M Y, H:i') }} WIB</td>
                        </tr>
                    </table>

                    <hr>

                    <div class="mt-3">
                        <h6 class="font-weight-bold text-navy"><i class="fas fa-align-left mr-2"></i> Deskripsi / Sinopsis</h6>
                        <div class="p-3 bg-light rounded border text-justify text-dark">
                            @if($bukus->deskripsi)
                                {!! nl2br(e($bukus->deskripsi)) !!}
                            @else
                                <em class="text-muted">Belum ada deskripsi untuk buku ini.</em>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection