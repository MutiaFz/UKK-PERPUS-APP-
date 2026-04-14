@extends('layouts.app')

@section('content')

<style>
    /* --- CSS Custom Sesuai Tema (Mengikuti index.blade.php) --- */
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
    .btn-custom-navy {
        background-color: #1B2F58;
        color: white;
        border-radius: 10px;
        padding: 8px 20px;
        text-decoration: none;
        transition: 0.3s;
        border: none;
    }
    .btn-custom-navy:hover {
        background-color: #142342;
        color: white;
    }
    
    /* --- Form Styling --- */
    .form-label {
        font-weight: 600;
        color: #1B2F58;
        margin-bottom: 0.5rem;
    }
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid #ced4da;
        padding: 10px 15px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #1B2F58;
        box-shadow: 0 0 0 0.2rem rgba(27, 47, 88, 0.25);
    }
    .form-control[readonly] {
        background-color: #f8f9fc;
        color: #6e707e;
        cursor: not-allowed;
    }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800" style="font-weight: bold; color: #1B2F58 !important;">
            <i class="fas fa-edit mr-2"></i> Edit Peminjaman Buku
        </h1>
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary shadow-sm" style="border-radius: 10px;">
            <i class="fas fa-arrow-left fa-sm text-white-50 mr-2"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" style="border-radius: 10px;">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-crud mb-4">
        <div class="card-header-crud py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold">Formulir Update Transaksi</h6>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('transaksi.update', $peminjaman->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kode Transaksi</label>
                        <input type="text" class="form-control font-weight-bold" value="{{ $peminjaman->kode_transaksi }}" readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nama Peminjam</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="border-radius: 10px 0 0 10px;"><i class="fas fa-user text-muted"></i></span>
                            </div>
                            <input type="text" class="form-control" style="border-radius: 0 10px 10px 0;" value="{{ $peminjaman->user->name ?? 'User Dihapus' }}" readonly>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Buku yang Dipinjam</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="border-radius: 10px 0 0 10px;"><i class="fas fa-book text-muted"></i></span>
                            </div>
                            <input type="text" class="form-control" style="border-radius: 0 10px 10px 0;" value="{{ $peminjaman->buku->judul ?? 'Buku Dihapus' }}" readonly>
                        </div>
                    </div>
                </div>

                <hr class="mt-2 mb-4">

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control" 
                               value="{{ old('tanggal_pinjam', \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="tanggal_rencana_kembali" class="form-label">Tenggat Kembali <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_rencana_kembali" id="tanggal_rencana_kembali" class="form-control text-danger font-weight-bold" 
                               value="{{ old('tanggal_rencana_kembali', \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status Peminjaman <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="menunggu_persetujuan" {{ old('status', $peminjaman->status) == 'menunggu_persetujuan' ? 'selected' : '' }}>Menunggu ACC</option>
                            <option value="dipinjam" {{ old('status', $peminjaman->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam (ACC)</option>
                            <option value="kembali" {{ old('status', $peminjaman->status) == 'kembali' ? 'selected' : '' }}>Sudah Kembali</option>
                            <option value="hilang" {{ old('status', $peminjaman->status) == 'hilang' ? 'selected' : '' }}>Hilang</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="denda" class="form-label">Nominal Denda</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text font-weight-bold bg-white" style="border-radius: 10px 0 0 10px;">Rp</span>
                            </div>
                            <input type="number" name="denda" id="denda" class="form-control" style="border-radius: 0 10px 10px 0;" 
                                   value="{{ old('denda', $peminjaman->denda ?? 0) }}" min="0" placeholder="Contoh: 5000">
                        </div>
                        <small class="text-muted">Isi 0 jika tidak ada denda.</small>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="reset" class="btn btn-outline-secondary mr-2" style="border-radius: 10px;">
                        <i class="fas fa-undo mr-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-custom-navy">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection