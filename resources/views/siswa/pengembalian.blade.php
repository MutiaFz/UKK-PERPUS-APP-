@extends('layouts.siswa')

@section('title', 'Riwayat Pengembalian')

@section('content')
<div class="card-custom p-4 bg-white shadow-sm rounded">
    <h3 class="section-title mb-1">Riwayat Pengembalian</h3>
    <p class="text-muted mb-4">Daftar buku yang sudah selesai kamu baca dan dikembalikan ke perpustakaan.</p>

    <div class="table-responsive">
        <table class="table table-borderless table-custom text-center align-middle">
            <thead class="bg-light">
                <tr>
                    <th class="text-start">Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Dikembalikan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                {{-- Looping data dari Controller --}}
                @forelse($riwayatPengembalian as $item)
                    <tr class="border-bottom">
                        <td class="fw-bold text-start">
                            <i class="fas fa-book me-2 text-primary"></i> {{ $item->buku->judul ?? 'Buku Tidak Ditemukan' }}
                        </td>
                        
                        {{-- Format Tanggal Pinjam --}}
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->translatedFormat('d M Y') }}</td>
                        
                        {{-- Format Tanggal Kembali (menggunakan updated_at saat admin klik kembalikan) --}}
                        <td class="text-success fw-bold">
                            {{ \Carbon\Carbon::parse($item->updated_at)->translatedFormat('d M Y') }}
                        </td>
                        
                        <td>
                            <span class="badge bg-success text-white border border-success">
                                <i class="fas fa-check-circle"></i> Selesai
                            </span>
                        </td>
                    </tr>
                @empty
                    {{-- Tampilan jika riwayat masih kosong --}}
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fas fa-history fa-3x mb-3 text-secondary"></i>
                            <p class="mb-0">Kamu belum memiliki riwayat pengembalian buku.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="alert alert-info border-dark mt-4 small fw-bold">
        <i class="fas fa-info-circle me-2"></i> Info: Untuk mengembalikan buku yang sedang dipinjam, silakan serahkan buku fisik secara langsung kepada Admin/Pustakawan di sekolah.
    </div>
</div>

<style>
    .table-custom th {
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
    .table-custom td {
        padding: 1rem 0.5rem;
    }
</style>
@endsection