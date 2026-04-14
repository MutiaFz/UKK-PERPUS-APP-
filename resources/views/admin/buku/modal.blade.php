<div class="modal fade" id="exampleModal{{ $buku->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel{{ $buku->id }}" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 15px; overflow: hidden; border: none;">
           
            <div class="modal-header" style="background-color: #1B2F58; color: white;">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel{{ $buku->id }}">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <i class="mb-4">
                        <img src="{{ asset('storage/' . $buku->cover_image) }}" alt="Cover" width="50" height="75" style="object-fit: cover; border-radius: 5px;">
                    </i>
                    <hr>
                    <p class="mb-0 text-gray-800">Apakah Anda yakin ingin menghapus data buku ini?</p>
                    <small class="text-danger">Data yang dihapus tidak dapat dikembalikan.</small>
                </div>

                <div class="card bg-light border-0 p-3" style="border-radius: 10px;">
                    <div class="row mb-2">
                        <div class="col-4 font-weight-bold text-navy" style="color: #1B2F58;">Kategori Buku</div>
                        <div class="col-8">: {{ $buku->kategori->nama_kategori }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 font-weight-bold text-navy" style="color: #1B2F58;">Judul Buku</div>
                        <div class="col-8">: {{ $buku->judul}}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 font-weight-bold text-navy" style="color: #1B2F58;">Pengarang</div>
                        <div class="col-8">: {{ $buku->penulis }}</div>
                    </div>
                    <div class="row">
                        <div class="col-4 font-weight-bold text-navy" style="color: #1B2F58;">Tahun Terbit</div>
                        <div class="col-8">: {{ $buku->tahun_terbit }}</div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal" style="border-radius: 8px;">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                
                <form action="{{ route('buku.destroy', $buku->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-trash-alt mr-1"></i> Ya, Hapus
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>