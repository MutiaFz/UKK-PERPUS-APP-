@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800" style="font-weight: 700; color: #1B2F58 !important;">
            <i class="fas fa-layer-group mr-2"></i> Detail Kategori
        </h1>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary shadow-sm" style="border-radius: 10px;">
            <i class="fas fa-arrow-left fa-sm mr-2"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4" style="border-radius: 15px; overflow: hidden;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #1B2F58;">
                    <h6 class="m-0 font-weight-bold text-white">Info Kategori</h6>
                </div>
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <span class="fa-stack fa-4x">
                            <i class="fas fa-circle fa-stack-2x text-gray-200"></i>
                            <i class="fas fa-book-open fa-stack-1x" style="color: #1B2F58;"></i>
                        </span>
                    </div>
                    <h4 class="font-weight-bold text-gray-800">{{ $kategoris->nama_kategori }}</h4>
                    <p class="text-muted small">
                        Dibuat pada: {{ $kategoris->created_at->format('d F Y') }}
                    </p>
                    
                    <hr>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4" style="border-radius: 15px;">
                <div class="card-header py-3" style="border-left: 5px solid #1B2F58;">
                    <h6 class="m-0 font-weight-bold" style="color: #1B2F58;">Detail Lengkap</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 30%; color: #1B2F58;">Nama Kategori</th>
                                <td style="font-weight: 600;">: {{ $kategoris->nama_kategori }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%; color: #1B2F58;">Deskripsi</th>
                                <td>: {{ $kategoris->deskripsi ?? 'Tidak ada deskripsi' }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%; color: #1B2F58;">Terakhir Diupdate</th>
                                <td>: {{ $kategoris->updated_at->diffForHumans() }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.kategori.modal', ['kategori' => $kategoris])

@endsection