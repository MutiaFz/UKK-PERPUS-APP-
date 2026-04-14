@extends('layouts.app')

@section('content')

<style>
    /* Card Style */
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

    /* Form Input Style (Supaya kotaknya Navy juga) */
    .form-label-navy {
        color: #1B2F58;
        font-weight: 700;
    }
    .form-control-navy {
        border: 2px solid #1B2F58; /* Border Navy */
        border-radius: 10px;       /* Sudut Melengkung */
        padding: 12px;
        color: #1B2F58;
    }
    .form-control-navy:focus {
        border-color: #4e73df;     /* Warna saat diklik */
        box-shadow: none;
        background-color: #f8f9fc;
    }

    /* Button Style */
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
    .btn-custom-secondary:hover {
        background-color: #60616f;
        color: white;
        text-decoration: none;
    }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0" style="font-weight: bold; color: #1B2F58 !important;">
            <i class="fas fa-plus-circle mr-2"></i> Tambah Kategori
        </h1>
        <a href="{{ route('kategori.index') }}" class="btn-custom-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50 mr-2"></i> Kembali
        </a>
    </div>

    <div class="card card-crud mb-4">
        
        <div class="card-header-crud">
            Form Kategori Baru
        </div>

        <div class="card-body p-4">
            
            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="font-weight-bold" style="color: #1B2F58;">Nama Kategori</label>
                    
                    <input type="text" 
                        name="nama_kategori" 
                        class="form-control @error('nama_kategori') is-invalid @enderror" 
                        value="{{ old('nama_kategori') }}" 
                        placeholder="Masukkan kategori...">
                    
                    @error('nama_kategori')
                        <div class="invalid-feedback font-weight-bold">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="deskripsi" class="form-label-navy">Deskripsi</label>
                    <textarea class="form-control form-control-navy @error('deskripsi') is-invalid @enderror" 
                              id="deskripsi" 
                              name="deskripsi" 
                              rows="4" 
                              placeholder="Tuliskan deskripsi singkat kategori ini...">{{ old('deskripsi') }}</textarea>
                    
                    @error('deskripsi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex justify-content-start mt-4">
                    <button type="submit" class="btn btn-custom-navy shadow-sm mr-3">
                        <i class="fas fa-save mr-2"></i> Simpan Data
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