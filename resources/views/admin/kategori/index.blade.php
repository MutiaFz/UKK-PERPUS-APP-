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
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800" style="font-weight: bold; color: #1B2F58 !important;">
            <i class="fas fa-tags mr-2"></i> Data Kategori
        </h1>
        <a href="{{ route('kategori.create') }}" class="btn btn-custom-navy shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50 mr-2"></i> Tambah Kategori
        </a>
    </div>

    @include('layouts.alert')

    <div class="card card-crud mb-4">
        <div class="card-header-crud py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold">Daftar Kategori</h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-crud" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Kategori</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kategori as $kategoris)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            
                            <td>{{ $kategoris->nama_kategori }}</td>
                            <td class="text-center">
                                <a href="{{ route('kategori.show',$kategoris->id) }}" class="btn btn-sm btn-info" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('kategori.edit',$kategoris->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#exampleModal{{ $kategoris->id }}">
                                <i class="fas fa-trash"></i>
                                </button>
                                @include('admin/kategori/modal')
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Data masih kosong.</td>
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




