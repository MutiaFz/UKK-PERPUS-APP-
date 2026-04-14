@extends('layouts.app')

@section('content')

<style>
    /* --- STYLE SAMA PERSIS DENGAN CREATE --- */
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
            <i class="fas fa-user-edit mr-2"></i> Edit Anggota
        </h1>
        <a href="{{ route('user.index') }}" class="btn btn-secondary shadow-sm" style="border-radius: 10px;">
            <i class="fas fa-arrow-left fa-sm text-white-50 mr-2"></i> Kembali
        </a>
    </div>

    <div class="card card-crud mb-4">
        <div class="card-header-crud">
            Form Perubahan Data: {{ $user->name }}
        </div>

        <div class="card-body p-4">
            
            <form action="{{ route('user.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT') <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label-navy">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-navy @error('name') is-invalid @enderror" 
                               name="name" 
                               value="{{ old('name', $user->name) }}" 
                               required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="role" class="form-label-navy">Role / Jabatan</label>
                        <select class="form-control form-select-navy @error('role') is-invalid @enderror" name="role" required>
                            <option value="" disabled>- Pilih Role -</option>
                            <option value="siswa" {{ (old('role', $user->role) == 'siswa') ? 'selected' : '' }}>Siswa</option>
                            <option value="admin" {{ (old('role', $user->role) == 'admin') ? 'selected' : '' }}>Admin / Petugas</option>
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label-navy">Alamat Email</label>
                        <input type="email" class="form-control form-control-navy @error('email') is-invalid @enderror" 
                               name="email" 
                               value="{{ old('email', $user->email) }}" 
                               required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label-navy">Password Baru <small class="text-muted font-weight-normal">(Opsional)</small></label>
                        <input type="password" class="form-control form-control-navy @error('password') is-invalid @enderror" 
                               name="password" 
                               placeholder="Kosongkan jika tidak ingin mengganti password...">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kelas" class="form-label-navy">Kelas</label>
                        @php $kelas_saat_ini = old('kelas', optional($user->anggota)->kelas); @endphp
                        
                        <select class="form-control form-select-navy @error('kelas') is-invalid @enderror" name="kelas">
                            <option value="" disabled {{ empty($kelas_saat_ini) ? 'selected' : '' }}>-- Pilih Kelas --</option>
                            
                            <optgroup label="Kelas X (Sepuluh)">
                                <option value="X RPL" {{ $kelas_saat_ini == 'X RPL' ? 'selected' : '' }}>X RPL</option>
                                <option value="X TKJ" {{ $kelas_saat_ini == 'X TKJ' ? 'selected' : '' }}>X TKJ</option>
                                <option value="X AKL" {{ $kelas_saat_ini == 'X AKL' ? 'selected' : '' }}>X AKL</option>
                            </optgroup>

                            <optgroup label="Kelas XI (Sebelas)">
                                <option value="XI RPL" {{ $kelas_saat_ini == 'XI RPL' ? 'selected' : '' }}>XI RPL</option>
                                <option value="XI TKJ" {{ $kelas_saat_ini == 'XI TKJ' ? 'selected' : '' }}>XI TKJ</option>
                                <option value="XI AKL" {{ $kelas_saat_ini == 'XI AKL' ? 'selected' : '' }}>XI AKL</option>
                            </optgroup>

                            <optgroup label="Kelas XII (Dua Belas)">
                                <option value="XII RPL" {{ $kelas_saat_ini == 'XII RPL' ? 'selected' : '' }}>XII RPL</option>
                                <option value="XII TKJ" {{ $kelas_saat_ini == 'XII TKJ' ? 'selected' : '' }}>XII TKJ</option>
                                <option value="XII AKL" {{ $kelas_saat_ini == 'XII AKL' ? 'selected' : '' }}>XII AKL</option>
                            </optgroup>
                        </select>
                        @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="no_telepon" class="form-label-navy">No. Telepon / WhatsApp</label>
                        <input type="number" class="form-control form-control-navy" 
                               name="no_telepon" 
                               value="{{ old('no_telepon', optional($user->anggota)->no_telepon) }}" 
                               placeholder="08...">
                    </div>
                </div>
                <div class="mb-4">
                    <label for="alamat" class="form-label-navy">Alamat Lengkap</label>
                    <textarea class="form-control form-control-navy" name="alamat" rows="3" placeholder="Masukkan alamat domisili...">{{ old('alamat', optional($user->anggota)->alamat) }}</textarea>
                </div>

                <div class="d-flex justify-content-start mt-2">
                    <button type="submit" class="btn btn-custom-navy shadow-sm mr-3">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                    <button type="reset" class="btn btn-warning shadow-sm" style="border-radius: 10px; color:white; font-weight:600;">
                        <i class="fas fa-undo mr-2"></i> Reset Awal
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection