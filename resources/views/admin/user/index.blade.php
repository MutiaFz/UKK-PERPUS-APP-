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
            <i class="fas fa-users mr-2"></i> Data Anggota
        </h1>
        <a href="{{ route('user.create')}}" class="btn btn-custom-navy shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50 mr-2"></i> Tambah Anggota
        </a>
    </div>

    <div class="card card-crud mb-4">
        <div class="card-header-crud py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold">Daftar Anggota</h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-crud" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        
                        <td class="font-weight-bold">
                            {{ $user->anggota->nama ?? $user->name }}
                        </td>

                        <td>{{ $user->email }}</td>

                        <td>
                            @if($user->role == 'admin')
                                <span class="badge badge-danger">Admin</span>
                            @else
                                <span class="badge badge-primary">Siswa</span>
                            @endif
                        </td>
                        
                        <td class="text-center">
                            <a href="{{ route('user.show', $user->id) }}" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#exampleModal{{ $user->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                            @include('admin/user/modal')
                        </td>
                    </tr>
                    @endforeach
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


