@extends('layouts.siswa')

@section('title', 'Informasi Peminjaman Aktif')

@section('content')
<style>
    /* --- CSS Tema Kertas Dokumen Resmi --- */
    .kertas-dokumen {
        background-color: #ffffff;
        padding: 40px 50px;
        border-radius: 4px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        border: 1px solid #e3e6f0;
        color: #000000;
        max-width: 850px;
        margin: 0 auto;
        font-family: 'Times New Roman', Times, serif;
    }
    
    .kop-dokumen {
        text-align: center;
        border-bottom: 3px double #000000;
        padding-bottom: 15px;
        margin-bottom: 25px;
    }
    
    .kop-dokumen h4 {
        margin: 0;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #000;
        font-size: 22px;
    }
    
    .kop-dokumen p {
        margin: 5px 0 0 0;
        font-size: 14px;
        font-family: Arial, sans-serif;
    }
    
    .judul-dokumen {
        text-align: center;
        font-weight: bold;
        text-decoration: underline;
        margin-bottom: 30px;
        font-size: 18px;
        letter-spacing: 1px;
    }
    
    .info-pemohon {
        margin-bottom: 25px;
        font-size: 16px;
    }
    
    .info-pemohon table td {
        padding: 4px 10px 4px 0;
        vertical-align: top;
    }
</style>

<div class="container-fluid py-4">
    <div class="kertas-dokumen">
        
        <div class="kop-dokumen">
            <h4>PERPUSTAKAAN BOOKS2HEARTS</h4>
            <p>Jl. Pendidikan No. 123, Kota Pelajar, Kode Pos 12345</p>
            <p>Email: perpus@books2hearts.sch.id | Telp: (021) 1234567</p>
        </div>

        <div class="judul-dokumen">
            INFORMASI STATUS PEMINJAMAN BUKU AKTIF
        </div>

        <div class="info-pemohon">
            <p>Data Peminjam:</p>
            <table border="0">
                <tr>
                    <td width="150"><strong>Nama Lengkap</strong></td>
                    <td width="10">:</td>
                    <td><strong>{{ Auth::user()->name }}</strong></td>
                </tr>
                <tr>
                    <td><strong>Tanggal Akses</strong></td>
                    <td>:</td>
                    <td>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td><strong>Status Anggota</strong></td>
                    <td>:</td>
                    <td>Siswa Aktif</td>
                </tr>
            </table>
        </div>

        <p style="font-size: 16px; margin-bottom: 15px;">
            Berikut adalah rincian buku yang saat ini sedang dalam proses pengajuan atau sedang Anda pinjam:
        </p>

        <div class="table-responsive bg-white p-3 rounded shadow-sm border" style="font-family: Arial, sans-serif;">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8f9fc; color: #1B2F58;">
                    <tr>
                        <th width="40%">Judul Buku</th>
                        <th width="20%" class="text-center">Status</th>
                        <th width="20%" class="text-center">Tgl Pinjam</th>
                        <th width="20%" class="text-center">Batas Kembali</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dipinjam as $item)
                    {{-- CEK APAKAH TERLAMBAT --}}
                    @php
                        $isTelat = false;
                        $hariTelat = 0;
                        if($item->status == 'dipinjam') {
                            $tglBatas = \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->startOfDay();
                            $hariIni = \Carbon\Carbon::now()->startOfDay();
                            
                            // Jika hari ini lebih besar dari tanggal batas kembali
                            if($hariIni->greaterThan($tglBatas)) {
                                $isTelat = true;
                                $hariTelat = $tglBatas->diffInDays($hariIni);
                            }
                        }
                    @endphp

                    {{-- Jika telat, beri warna merah samar (table-danger) pada baris --}}
                    <tr class="{{ $isTelat ? 'table-danger' : '' }}">
                        <td class="fw-bold" style="color: {{ $isTelat ? '#dc3545' : '#333' }};">
                            {{ $item->buku->judul }}
                        </td>
                        <td class="text-center">
                            @if($item->status == 'menunggu_persetujuan')
                                <span class="badge text-dark border border-warning px-2 py-1" style="background-color: #fff3cd;">
                                    <i class="fas fa-clock"></i> Menunggu ACC
                                </span>
                            @elseif($item->status == 'dipinjam' && !$isTelat)
                                <span class="badge text-white px-2 py-1" style="background-color: #198754;">
                                    <i class="fas fa-check-circle"></i> Dipinjam
                                </span>
                            @elseif($item->status == 'dipinjam' && $isTelat)
                                <span class="badge text-white px-2 py-1 shadow-sm" style="background-color: #dc3545;">
                                    <i class="fas fa-exclamation-triangle"></i> Terlambat ({{ $hariTelat }} Hari)
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') : '-' }}
                        </td>
                        <td class="text-center {{ $isTelat ? 'fw-bold text-danger' : '' }}">
                            {{ $item->tanggal_rencana_kembali ? \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('d M Y') : '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            <em>Kamu tidak memiliki buku yang sedang dipinjam atau menunggu persetujuan.</em>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p style="font-size: 14px; text-align: justify; margin-top: 25px;">
            <em>* Harap kembalikan buku tepat pada waktunya sesuai dengan tanggal batas kembali yang tertera di atas untuk menghindari denda perpustakaan.</em>
        </p>

        <div style="clear: both; margin-top: 30px; text-align: right; border-top: 1px dashed #ccc; padding-top: 20px;">
            <p style="font-size: 14px; color: #555; display: inline-block; margin-right: 15px; font-family: Arial, sans-serif;">Ingin mencari buku lain?</p>
            <a href="{{ route('siswa.kategori') }}" class="btn text-white px-4 py-2 shadow-sm" style="background-color: #1B2F58; font-family: Arial, sans-serif; border-radius: 6px; text-decoration: none; display: inline-block;">
                <i class="fas fa-plus-circle mr-2"></i> Pinjam Buku Baru
            </a>
        </div>

    </div>
</div>
@endsection