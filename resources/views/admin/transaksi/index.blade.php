@extends('layouts.app')

@section('content')

<style>
    /* --- CSS Custom Sesuai Permintaan --- */
    .card-crud {
        border: 2px solid #1B2F58;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        overflow: hidden;
        background-color: #ffffff;
    }
    .card-header-crud {
        background-color: #ffffff;
        border-bottom: 2px solid #1B2F58;
        color: #1B2F58;
        font-weight: 700;
        padding: 20px;
        font-size: 1.1rem;
    }
    .table-crud thead th {
        background-color: #1B2F58;
        color: #ffffff;
        border: none;
        padding: 15px;
        vertical-align: middle;
    }
    .table-crud tbody td {
        padding: 15px;
        vertical-align: middle;
        color: #1B2F58;
        border-bottom: 1px solid #e3e6f0;
    }
    .table-crud tbody tr:nth-of-type(odd) {
        background-color: #f8f9fc;
    }
    .btn-custom-navy {
        background-color: #1B2F58;
        color: white;
        border-radius: 10px;
        padding: 8px 20px;
        text-decoration: none;
    }
    .btn-custom-navy:hover {
        background-color: #142342;
        color: white;
    }
    .badge-status {
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.85em;
    }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800" style="font-weight: bold; color: #1B2F58 !important;">
            <i class="fas fa-handshake mr-2"></i> Data Transaksi
        </h1>
        <a href="{{ route('transaksi.create') }}" class="btn btn-custom-navy shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50 mr-2"></i> Tambah Peminjaman
        </a>
    </div>

    @include('layouts.alert')

    <div class="card card-crud mb-4">
        <div class="card-header-crud py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold">Daftar Peminjaman & Pengembalian</h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-crud" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Kode Transaksi</th>
                            <th>Peminjam</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tenggat</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $peminjamans)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="font-weight-bold">{{ $peminjamans->kode_transaksi }}</td>
                            <td>
                                <i class="fas fa-user-circle mr-1 text-muted"></i>
                                {{ $peminjamans->user->name ?? 'User Dihapus' }}
                            </td>
                            <td>{{ $peminjamans->buku->judul ?? 'Buku Dihapus' }}</td>
                            <td>{{ $peminjamans->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td class="font-weight-bold text-danger">
                                {{ $peminjamans->tanggal_rencana_kembali->format('d/m/Y') }}
                            </td>
                            <td>
                                @if($peminjamans->status == 'dipinjam')
                                    <span class="badge badge-warning badge-status">
                                        <i class="fas fa-clock mr-1"></i> Dipinjam
                                    </span>
                                @elseif($peminjamans->status == 'kembali')
                                    <span class="badge badge-success badge-status">
                                        <i class="fas fa-check-circle mr-1"></i> Kembali
                                    </span>
                                @elseif($peminjamans->status == 'hilang')
                                    <span class="badge badge-dark badge-status" style="background-color: #343a40;">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Hilang
                                    </span>
                                @elseif($peminjamans->status == 'menunggu_persetujuan')
                                    <span class="badge badge-info badge-status">
                                        <i class="fas fa-spinner fa-spin mr-1"></i> Menunggu ACC
                                    </span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $dendaTampil = $peminjamans->denda; 

                                    // Hitung denda berjalan hanya jika statusnya masih dipinjam
                                    if($peminjamans->status == 'dipinjam') {
                                        $sekarang = \Carbon\Carbon::now();
                                        $tenggat = \Carbon\Carbon::parse($peminjamans->tanggal_rencana_kembali);
                                        
                                        if($sekarang->gt($tenggat)) {
                                            $selisih = $tenggat->diffInDays($sekarang);
                                            $dendaTampil = $selisih * 1000; 
                                        }
                                    }
                                @endphp

                                @if($dendaTampil > 0)
                                    <span class="{{ $peminjamans->status == 'hilang' ? 'text-dark' : 'text-danger' }} font-weight-bold">
                                        Rp {{ number_format($dendaTampil, 0, ',', '.') }}
                                    </span>
                                    @if($peminjamans->status == 'dipinjam')
                                        <br><small class="text-muted" style="font-size: 0.7rem;">(Berjalan)</small>
                                    @elseif($peminjamans->status == 'hilang')
                                        <br><small class="text-muted" style="font-size: 0.7rem;">(Ganti Rugi)</small>
                                    @endif
                                @else
                                    <span class="text-success">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($peminjamans->status == 'dipinjam')
                                    <button class="btn btn-sm btn-success mb-1" data-toggle="modal" data-target="#modalKembali{{ $peminjamans->id }}" title="Kembalikan Buku">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                @endif
                                <a href="{{ route('transaksi.edit',$peminjamans->id) }}" class="btn btn-sm btn-warning mb-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-sm btn-danger mb-1" data-toggle="modal" data-target="#exampleModal{{ $peminjamans->id }}" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @include('admin.transaksi.modal')
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center p-4">Data transaksi belum tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" 
                }
            });
        });
    </script>
@endsection

<script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{!! session('success') !!}',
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
            text: '{!! session('error') !!}',
            showConfirmButton: true
        })
    </script>
@endif