<div class="modal fade" id="exampleModal{{ $peminjamans->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel{{ $peminjamans->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 15px; overflow: hidden; border: none;">
            
            <div class="modal-header" style="background-color: #1B2F58; color: white;">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel{{ $peminjamans->id }}">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <i class="fas fa-book fa-3x text-muted mb-4"></i>
                    <hr>
                    <p class="mb-0 text-gray-800">Apakah Anda yakin ingin menghapus data transaksi ini?</p>
                    <small class="text-danger">Data yang dihapus tidak dapat dikembalikan.</small>
                </div>

                <div class="card bg-light border-0 p-3" style="border-radius: 10px;">
                    <div class="row mb-2">
                        <div class="col-4 font-weight-bold text-navy" style="color: #1B2F58;">Kategori Buku</div>
                        <div class="col-8">: {{ $peminjamans->buku->kategori->nama_kategori ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 font-weight-bold text-navy" style="color: #1B2F58;">Judul Buku</div>
                        <div class="col-8">: {{ $peminjamans->buku->judul ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 font-weight-bold text-navy" style="color: #1B2F58;">Pengarang</div>
                        <div class="col-8">: {{ $peminjamans->buku->penulis ?? '-' }}</div>
                    </div>
                    <div class="row">
                        <div class="col-4 font-weight-bold text-navy" style="color: #1B2F58;">Tahun Terbit</div>
                        <div class="col-8">: {{ $peminjamans->buku->tahun_terbit ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal" style="border-radius: 8px;">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                
                <form action="{{ route('transaksi.kembali', $peminjamans->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <p>Yakin buku <b>{{ $peminjamans->buku->judul }}</b> sudah dikembalikan?</p>
                    <button type="submit" class="btn btn-success">Ya, Kembalikan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKembali{{ $peminjamans->id }}" tabindex="-1" role="dialog" aria-labelledby="modalKembaliLabel{{ $peminjamans->id }}" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 15px; overflow: hidden; border: none;">
            
            <div class="modal-header" style="background-color: #28a745; color: white;">
                <h5 class="modal-title font-weight-bold" id="modalKembaliLabel{{ $peminjamans->id }}">
                    <i class="fas fa-check-circle mr-2"></i> Konfirmasi Pengembalian
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <i class="fas fa-hand-holding-heart fa-3x text-success mb-4"></i>
                    <hr>
                    <p class="mb-0 text-gray-800">Buku fisik sudah diserahkan dan kondisinya baik?</p>
                    <small class="text-muted">Status akan diubah menjadi "Kembali" dan stok buku otomatis bertambah.</small>
                </div>

                <div class="card bg-light border-0 p-3" style="border-radius: 10px;">
                    <div class="row mb-2">
                        <div class="col-5 font-weight-bold text-success">Nama Siswa</div>
                        <div class="col-7">: {{ $peminjamans->user->name ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 font-weight-bold text-success">Judul Buku</div>
                        <div class="col-7">: {{ $peminjamans->buku->judul ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 font-weight-bold text-success">Tgl Pinjam</div>
                        <div class="col-7">: {{ \Carbon\Carbon::parse($peminjamans->tanggal_pinjam)->format('d/m/Y') }}</div>
                    </div>
                    <div class="row">
                        <div class="col-5 font-weight-bold text-success">Denda</div>
                        <div class="col-7 text-danger font-weight-bold">: Rp {{ number_format($peminjamans->denda ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal" style="border-radius: 8px;">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                
                <form action="{{ route('transaksi.kembalikan', $peminjamans->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-check mr-1"></i> Ya, Kembalikan
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>