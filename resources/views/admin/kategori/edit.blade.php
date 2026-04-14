@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800" style="font-weight: 700; color: #1B2F58;">
            <i class="fas fa-edit mr-2"></i> Edit Kategori
        </h1>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary shadow-sm" style="border-radius: 10px;">
            <i class="fas fa-arrow-left fa-sm mr-2"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4" style="border-radius: 15px;">
        <div class="card-header py-3" style="background-color: #1B2F58; border-top-left-radius: 15px; border-top-right-radius: 15px;">
            <h6 class="m-0 font-weight-bold text-white">Form Perubahan Data</h6>
        </div>
        <div class="card-body">
            
            <form action="{{ route('kategori.update', $kategoris->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="font-weight-bold" style="color: #1B2F58;">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="nama_kategori" 
                               class="form-control @error('nama_kategori') is-invalid @enderror" 
                               value="{{ old('nama_kategori', $kategoris->nama_kategori) }}" 
                               placeholder="Masukkan Nama Kategori...">
                        
                        @error('nama_kategori')
                            <div class="invalid-feedback font-weight-bold">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="font-weight-bold" style="color: #1B2F58;">Deskripsi</label>
                        <textarea name="deskripsi" 
                                  class="form-control @error('deskripsi') is-invalid @enderror" 
                                  rows="4" 
                                  placeholder="Deskripsi singkat kategori (opsional)...">{{ old('deskripsi', $kategoris->deskripsi) }}</textarea>
                        
                        @error('deskripsi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4 py-2" style="background-color: #1B2F58; border: none; border-radius: 10px;">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection