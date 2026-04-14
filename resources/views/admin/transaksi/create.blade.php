@extends('layouts.app')

@section('content')

<style>
    /* --- CSS Custom (Konsisten dengan Index) --- */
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
    .form-label-custom {
        color: #1B2F58;
        font-weight: 600;
    }
    .form-control-custom {
        border: 1px solid #cdd3e0;
        border-radius: 10px;
        padding: 10px 15px;
        height: auto;
    }
    .form-control-custom:focus {
        border-color: #1B2F58;
        box-shadow: 0 0 0 0.2rem rgba(27, 47, 88, 0.25);
    }
    .btn-custom-navy {
        background-color: #1B2F58;
        color: white;
        border-radius: 10px;
        padding: 10px 25px;
        font-weight: 600;
        text-decoration: none;
        border: none;
    }
    .btn-custom-navy:hover {
        background-color: #142342;
        color: white;
    }
    .btn-custom-secondary {
        background-color: #eaecf4;
        color: #5a5c69;
        border-radius: 10px;
        padding: 10px 25px;
        font-weight: 600;
        text-decoration: none;
        border: none;
    }
    .btn-custom-secondary:hover {
        background-color: #d1d3e2;
        color: #3a3b45;
        text-decoration: none;
    }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800" style="font-weight: bold; color: #1B2F58 !important;">
            <i class="fas fa-plus-circle mr-2"></i> Tambah Peminjaman
        </h1>
        <a href="{{ route('transaksi.index') }}" class="btn btn-custom-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm mr-2"></i> Kembali
        </a>
    </div>

    @include('layouts.alert')

    <div class="card card-crud mb-4">
        <div class="card-header-crud py-3">
            <h6 class="m-0 font-weight-bold">Formulir Peminjaman Buku</h6>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        
                        <div class="form-group mb-4">
                            <label class="form-label-custom">Nama Peminjam (Siswa)</label>
                            <select name="user_id" class="form-control form-control-custom @error('user_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->anggota->nama ?? $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label-custom">Buku yang Dipinjam</label>
                            <select name="buku_id" class="form-control form-control-custom @error('buku_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach($bukus as $buku)
                                    <option value="{{ $buku->id }}" {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                                        {{ $buku->judul }} — Stok: {{ $buku->stok }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted ml-1">*Hanya buku dengan stok > 0 yang muncul.</small>
                            @error('buku_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="col-md-6">
                        
                        <div class="form-group mb-4">
                            <label class="form-label-custom">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" id="tgl_pinjam" 
                                   class="form-control form-control-custom @error('tanggal_pinjam') is-invalid @enderror" 
                                   value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                            @error('tanggal_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label-custom">
                                Rencana Tanggal Kembali (Deadline)
                            </label>
                            <input type="date" name="tanggal_rencana_kembali" id="tgl_kembali"
                                   class="form-control form-control-custom @error('tanggal_rencana_kembali') is-invalid @enderror" 
                                   value="{{ old('tanggal_rencana_kembali', date('Y-m-d', strtotime('+7 days'))) }}" required>
                            <small class="text-info font-weight-bold ml-1">
                                <i class="fas fa-info-circle"></i> Default: 7 Hari peminjaman
                            </small>
                            @error('tanggal_rencana_kembali')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <hr class="sidebar-divider my-4">

                <div class="d-flex justify-content-end">
                    <button type="reset" class="btn btn-custom-secondary mr-3">
                        <i class="fas fa-sync-alt mr-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-custom-navy">
                        <i class="fas fa-save mr-1"></i> Simpan Transaksi
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
    // Script Sederhana:
    // Jika tanggal pinjam diubah, otomatis set tanggal kembali +7 hari
    document.getElementById('tgl_pinjam').addEventListener('change', function() {
        let tglPinjam = new Date(this.value);
        
        if (!isNaN(tglPinjam.getTime())) {
            // Tambah 7 hari
            tglPinjam.setDate(tglPinjam.getDate() + 7);
            
            // Format ke YYYY-MM-DD
            let year = tglPinjam.getFullYear();
            let month = ('0' + (tglPinjam.getMonth() + 1)).slice(-2);
            let day = ('0' + tglPinjam.getDate()).slice(-2);
            
            document.getElementById('tgl_kembali').value = `${year}-${month}-${day}`;
        }
    });
</script>
@endsection