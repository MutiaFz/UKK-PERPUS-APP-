@extends('layouts.app')

@section('content')

<style>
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
    .form-label-navy {
        color: #1B2F58;
        font-weight: 700;
        font-size: 0.9rem;
    }
    .form-control-navy, .form-select-navy {
        border: 2px solid #1B2F58;
        border-radius: 10px;
        padding: 10px 12px;
        color: #1B2F58;
        height: 50px;
        line-height: 1.5; 
        width: 100%; 
        background-color: white;
    }
    .form-control-navy:focus, .form-select-navy:focus {
        border-color: #4e73df;
        box-shadow: none;
        background-color: #f8f9fc;
    }
    .btn-custom-navy {
        background-color: #1B2F58;
        color: white;
        border-radius: 10px;
        padding: 10px 25px;
        border: none;
        font-weight: 600;
    }
    .btn-custom-navy:hover {
        background-color: #142342;
        color: white;
    }
    .btn-custom-secondary {
        background-color: #858796;
        color: white;
        border-radius: 10px;
        padding: 10px 25px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
    }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0" style="font-weight: bold; color: #1B2F58 !important;">
            <i class="fas fa-user-plus mr-2"></i> Tambah Anggota
        </h1>
        <a href="{{ route('user.index') }}" class="btn btn-secondary shadow-sm" style="border-radius: 10px;">
            <i class="fas fa-arrow-left fa-sm text-white-50 mr-2"></i> Kembali
        </a>
    </div>

    <div class="card card-crud mb-4">
        <div class="card-header-crud">
            Form Registrasi Anggota Baru
        </div>

        <div class="card-body p-4">
            
            <form action="{{ route('user.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label-navy">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-navy @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap..." required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="role" class="form-label-navy">Role / Jabatan</label>
                        <select class="form-control form-select-navy @error('role') is-invalid @enderror" name="role" required>
                            <option value="" disabled selected>- Pilih Role -</option>
                            <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin / Petugas</option>
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label-navy">Alamat Email</label>
                        <input type="email" class="form-control form-control-navy @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="nama@sekolah.sch.id" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label-navy">Password</label>
                        <input type="password" class="form-control form-control-navy @error('password') is-invalid @enderror" name="password" placeholder="Minimal 6 karakter..." required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kelas" class="form-label-navy">Kelas</label>
                        <input type="text" class="form-control form-control-navy" name="kelas" value="{{ old('kelas') }}" placeholder="Contoh: XII RPL 1">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="no_telepon" class="form-label-navy">No. Telepon / WhatsApp</label>
                        <input type="number" class="form-control form-control-navy" name="no_telepon" value="{{ old('no_telepon') }}" placeholder="08...">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="alamat" class="form-label-navy">Alamat Lengkap</label>
                    <textarea class="form-control form-control-navy" name="alamat" rows="3" placeholder="Masukkan alamat domisili...">{{ old('alamat') }}</textarea>
                </div>

                <div class="d-flex justify-content-start mt-2">
                    <button type="submit" class="btn btn-custom-navy shadow-sm mr-3">
                        <i class="fas fa-save mr-2"></i> Simpan Anggota
                    </button>
                    <button type="reset" class="btn btn-warning shadow-sm" style="border-radius: 10px; color:white; font-weight:600;">
                        <i class="fas fa-sync-alt mr-2"></i> Reset
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

