@extends('layouts.app')

@section('content')

<style>
    /* Font & Warna Dasar */
    .text-h2h-dark { color: #2c3e50; }
    .text-h2h-pink { color: #ff6b81; }
    .text-h2h-blue { color: #70a1ff; }
    
    /* Styling Kartu yang Cute */
    .card-h2h {
        border: none;
        border-radius: 20px; /* Sudut membulat */
        background-color: #ffffff;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05); /* Bayangan lembut */
        transition: transform 0.3s ease;
    }

    /* Garis pinggir warna-warni */
    .border-left-pink { border-left: 5px solid #8786c4cc !important; }
    .border-left-blue { border-left: 5px solid #70a1ff !important; }
    .border-left-purple { border-left: 5px solid #a29bfe !important; }

    /* Styling Ikon */
    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .bg-pink-light { background-color: #ffeaa7; color: #ff6b81; }
    .bg-blue-light { background-color: #dfe6e9; color: #70a1ff; }
    .bg-purple-light { background-color: #e0dcfc; color: #a29bfe; }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-h2h-dark font-weight-bold">
            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
        </h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" style="background-color: #ff6b81; border:none; border-radius: 15px;">
            <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
        </a>
    </div>

    <div class="row">

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card card-h2h border-left-pink h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-h2h-pink text-uppercase mb-1">
                                Koleksi Buku</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalBuku ?? 0 }} Judul</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-pink-light">
                                <i class="fas fa-book fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card card-h2h border-left-blue h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-h2h-blue text-uppercase mb-1">
                                Total Admin</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUsers ?? 0 }} Admin</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-blue-light">
                                <i class="fas fa-user-shield"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card card-h2h border-left-blue h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-h2h-blue text-uppercase mb-1">
                                Besties Bergabung</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAnggota ?? 0 }} Siswa</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-blue-light">
                                <i class="fas fa-smile-wink fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card card-h2h border-left-purple h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1" style="color: #a29bfe !important;">
                                Sedang Dipinjam
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPeminjaman ?? 0 }} Buku</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-purple-light">
                                <i class="fas fa-book-reader fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card card-h2h shadow mb-4">
                <div class="card-body text-center p-5" style="background-image: linear-gradient(to right, #74ebd5 0%, #9face6 100%); border-radius: 20px; color: white;">
                    <h2 class="font-weight-bold">Hi, Librarian! 👋</h2>
                    <p class="mb-0">Siap menyebarkan literasi hari ini? Cek data buku terbaru yuk!</p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection