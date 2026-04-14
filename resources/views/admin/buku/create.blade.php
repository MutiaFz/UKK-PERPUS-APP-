@extends('layouts.app')

@section('content')

<style>
    /* --- CSS Custom Navy Theme --- */
    .card-crud {
        border: 2px solid #1B2F58;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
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
    .btn-custom-navy {
        background-color: #1B2F58;
        color: white;
        border-radius: 10px;
        padding: 10px 25px;
        text-decoration: none;
        border: none;
        transition: 0.3s;
    }
    .btn-custom-navy:hover {
        background-color: #142342;
        color: white;
        transform: translateY(-2px);
    }
    .form-control:focus {
        border-color: #1B2F58;
        box-shadow: 0 0 0 0.2rem rgba(27, 47, 88, 0.25);
    }
    .img-preview {
        width: 150px;
        height: 200px;
        object-fit: cover;
        border: 2px dashed #ddd;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #aaa;
        margin-top: 10px;
    }
</style>

<div class="container-fluid mb-5">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800" style="font-weight: bold; color: #1B2F58 !important;">
            <i class="fas fa-plus-circle mr-2"></i> Tambah Buku Baru
        </h1>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary shadow-sm" style="border-radius: 10px;">
            <i class="fas fa-arrow-left fa-sm text-white-50 mr-2"></i> Kembali
        </a>
    </div>

    @include('layouts.alert')

    <div class="card card-crud">
        <div class="card-header-crud">
            <i class="fas fa-edit mr-2"></i> 
        </div>
        <div class="card-body">
            
            <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-8">
                        
                        {{-- Judul Buku --}}
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" name="judul" value="{{ old('judul') }}" placeholder="Masukkan Judul Buku">
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            {{-- ISBN --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">No. ISBN <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('isbn') is-invalid @enderror" name="isbn" value="{{ old('isbn') }}" placeholder="Contoh: 978-602-1234">
                                    @error('isbn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            {{-- Penulis --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">Penulis <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('penulis') is-invalid @enderror" name="penulis" value="{{ old('penulis') }}" placeholder="Nama Penulis">
                                    @error('penulis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            {{-- Kategori (Dropdown) --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">Kategori <span class="text-danger">*</span></label>
                                    <select name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                                {{ $kategori->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kategori_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Tahun Terbit --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">Tanggal Terbit</label>
                                    <input type="date" class="form-control @error('tahun_terbit') is-invalid @enderror" name="tahun_terbit" value="{{ old('tahun_terbit') }}">
                                    @error('tahun_terbit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Stok --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">Stok Awal</label>
                                    <input type="number" class="form-control @error('stok') is-invalid @enderror" name="stok" value="{{ old('stok', 0) }}" min="0">
                                    @error('stok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Deskripsi Singkat</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" name="deskripsi" rows="4" placeholder="Masukkan sinopsis atau deskripsi buku...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Cover Buku</label>
                            
                            <div class="img-preview mb-3" id="imgPreviewDiv">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                            <img id="preview" src="#" alt="Preview" style="display:none; width: 150px; height: 200px; object-fit: cover; border-radius: 10px; border: 2px solid #1B2F58;" class="mb-3">

                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('cover_image') is-invalid @enderror" id="cover_image" name="cover_image" onchange="previewImage()" accept="image/*">
                                <label class="custom-file-label" for="cover_image">Pilih File...</label>
                                <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB</small>
                            </div>
                            @error('cover_image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="sidebar-divider">

                <div class="row">
                    <div class="col-12 text-right">
                        <button type="reset" class="btn btn-light border shadow-sm mr-2" style="border-radius: 10px;">Reset</button>
                        <button type="submit" class="btn btn-custom-navy shadow">
                            <i class="fas fa-save mr-2"></i> Simpan Buku
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- Script Khusus Preview Gambar --}}
<script>
    function previewImage() {
        const image = document.querySelector('#cover_image');
        const imgPreview = document.querySelector('#preview');
        const placeholder = document.querySelector('#imgPreviewDiv');

        // Ubah label file input jadi nama file
        const fileName = image.files[0].name;
        image.nextElementSibling.innerText = fileName;

        imgPreview.style.display = 'block';
        placeholder.style.display = 'none';

        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);

        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
        }
    }
</script>

@endsection