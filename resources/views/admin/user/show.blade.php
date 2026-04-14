@extends('layouts.app')

@section('content')

<style>
    /* --- Style Konsisten dengan Create/Edit --- */
    .text-navy {
        color: #1B2F58 !important;
    }
    .bg-navy {
        background-color: #1B2F58 !important;
        color: white;
    }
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
        margin: 0 auto -50px auto; /* Membuat avatar menjorok ke atas */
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
    .detail-label {
        font-weight: 700;
        color: #1B2F58;
        font-size: 0.9rem;
    }
    .detail-value {
        color: #5a5c69;
        font-weight: 500;
    }
    .btn-custom-secondary {
        background-color: #e3e6f0;
        color: #1B2F58;
        border-radius: 10px;
        padding: 8px 20px;
        font-weight: 600;
        text-decoration: none;
    }
    .btn-custom-secondary:hover {
        background-color: #d1d3e2;
        color: #1B2F58;
    }
    .list-group-item {
        border-left: none;
        border-right: none;
        padding: 15px 0;
    }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-navy" style="font-weight: bold;">
            <i class="fas fa-id-card-alt mr-2"></i> Detail Anggota
        </h1>
        <a href="{{ route('user.index') }}" class="btn-custom-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm mr-2"></i> Kembali
        </a>
    </div>

    <div class="row">

        <div class="col-lg-4 mb-4">
            <div class="card card-crud h-100">
                <div class="card-header-profile">
                    <h6 class="m-0 font-weight-bold opacity-75">Kartu Tanda Anggota</h6>
                </div>
                
                <div class="avatar-circle">
                    <i class="fas fa-user fa-3x text-navy"></i>
                </div>

                <div class="card-body text-center">
                    <div class="profile-name">
                        {{ $user->anggota->nama ?? $user->name }}
                    </div>
                    
                    <div class="mb-3">
                        @if($user->role == 'admin')
                            <span class="badge badge-danger px-3 py-2 profile-role">Administrator</span>
                        @elseif($user->role == 'petugas')
                            <span class="badge badge-warning px-3 py-2 profile-role text-white">Petugas</span>
                        @else
                            <span class="badge badge-primary px-3 py-2 profile-role" style="background-color: #1B2F58;">
                                Siswa
                            </span>
                        @endif
                    </div>

                    <p class="text-muted small mb-4">
                        Terdaftar sejak: {{ $user->created_at->format('d F Y') }}
                    </p>

                    <hr>

                    <div class="row text-center mt-3">
                        <div class="col-6 border-right">
                            <h5 class="font-weight-bold text-navy mb-0">0</h5>
                            <small class="text-gray-500">Buku Dipinjam</small>
                        </div>
                        <div class="col-6">
                            <h5 class="font-weight-bold text-navy mb-0">0</h5>
                            <small class="text-gray-500">Total Kembali</small>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-block font-weight-bold text-white" style="border-radius: 10px;">
                            <i class="fas fa-edit mr-2"></i> Edit Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card card-crud h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-navy" style="border-left: 4px solid #1B2F58; padding-left: 10px;">
                        Informasi Pribadi
                    </h6>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tbody>
                                <tr class="border-bottom">
                                    <td width="35%" class="detail-label">
                                        <i class="fas fa-envelope mr-2 text-gray-400"></i> Alamat Email
                                    </td>
                                    <td class="detail-value">{{ $user->email }}</td>
                                </tr>

                                <tr class="border-bottom">
                                    <td class="detail-label">
                                        <i class="fas fa-graduation-cap mr-2 text-gray-400"></i> Kelas
                                    </td>
                                    <td class="detail-value">
                                        {{ $user->anggota->kelas ?? '-' }}
                                    </td>
                                </tr>

                                <tr class="border-bottom">
                                    <td class="detail-label">
                                        <i class="fab fa-whatsapp mr-2 text-gray-400"></i> No. Telepon
                                    </td>
                                    <td class="detail-value">
                                        {{ $user->anggota->no_telepon ?? '-' }}
                                    </td>
                                </tr>

                                <tr class="border-bottom">
                                    <td class="detail-label">
                                        <i class="fas fa-map-marker-alt mr-2 text-gray-400"></i> Alamat Domisili
                                    </td>
                                    <td class="detail-value">
                                        {{ $user->anggota->alamat ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="detail-label">
                                        <i class="fas fa-fingerprint mr-2 text-gray-400"></i> Status Akun
                                    </td>
                                    <td class="detail-value">
                                        <span class="text-success font-weight-bold">
                                            <i class="fas fa-check-circle"></i> Aktif
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection