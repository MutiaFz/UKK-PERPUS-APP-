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
    .img-preview-container {
        border: 2px dashed #ddd;
        border-radius: 10px;
        padding: 10px;
        text-align: center;
        position: relative;
        background-color: #f8f9fc;
    }
    .img-preview {
        max-width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #1B2F58;
    }
</style>

<div class="container-fluid mb-5">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800" style="font-weight: bold; color: #1B2F58 !important;">
            <i class="fas fa-edit mr-2"></i> Edit Data Buku
        </h1>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary shadow-sm" style="border-radius: 10px;">
            <i class="fas fa-arrow-left fa-sm text-white-50 mr-2"></i> Kembali
        </a>
    </div>

    @include('layouts.alert')

    <div class="card card-crud">
        <div class="card-header-crud">
            <span><i class="fas fa-pen-square mr-2"></i> Form Perubahan Data</span>
        </div>
        <div class="card-body">
            
            <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-8">
                        
                        {{-- Judul Buku --}}
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" name="judul" value="{{ old('judul', $buku->judul) }}">
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            {{-- ISBN --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">No. ISBN <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('isbn') is-invalid @enderror" name="isbn" value="{{ old('isbn', $buku->isbn) }}">
                                    @error('isbn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            {{-- Penulis --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">Penulis <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('penulis') is-invalid @enderror" name="penulis" value="{{ old('penulis', $buku->penulis) }}">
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
                                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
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
                                    <input type="date" class="form-control @error('tahun_terbit') is-invalid @enderror" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
                                    @error('tahun_terbit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Stok --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">Stok</label>
                                    <input type="number" class="form-control @error('stok') is-invalid @enderror" name="stok" value="{{ old('stok', $buku->stok) }}" min="0">
                                    @error('stok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Deskripsi Singkat</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" name="deskripsi" rows="5">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Cover Buku</label>
                            <div class="img-preview-container mb-3">
                                @if($buku->cover_image)
                                    <img id="preview" src="{{ asset('storage/' . $buku->cover_image) }}" alt="Preview" class="img-preview shadow-sm">
                                @else
                                    <img id="preview" src="https://via.placeholder.com/150x200?text=No+Cover" alt="Preview" class="img-preview shadow-sm">
                                @endif
                                <p class="text-muted small mt-2 mb-0" id="fileNameLabel">Cover Saat Ini</p>
                            </div>

                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('cover_image') is-invalid @enderror" id="cover_image" name="cover_image" onchange="previewImage()" accept="image/*">
                                <label class="custom-file-label" for="cover_image">Ganti Cover...</label>
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle"></i> Biarkan kosong jika tidak ingin mengubah cover.
                            </small>
                            @error('cover_image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="sidebar-divider">

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4 py-2" style="background-color: #1B2F58; border: none; border-radius: 10px;">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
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
        const fileNameLabel = document.querySelector('#fileNameLabel');
        // Mengubah label input file bootstrap
        const label = document.querySelector('.custom-file-label');

        if(image.files && image.files[0]){
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
                fileNameLabel.innerText = "Preview Cover Baru: " + image.files[0].name;
                fileNameLabel.classList.remove('text-muted');
                fileNameLabel.classList.add('text-success', 'font-weight-bold');
                
                // Update text label input file
                label.innerText = image.files[0].name;
            }
        }
    }
</script>

@endsection