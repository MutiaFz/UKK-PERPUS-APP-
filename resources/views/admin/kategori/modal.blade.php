<div class="modal fade" id="exampleModal{{ $kategoris->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel{{ $kategoris->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 15px; overflow: hidden; border: none;">
            
            <div class="modal-header" style="background-color: #1B2F58; color: white;">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel{{ $kategoris->id }}">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <i class="fas fa-tags mr-2 fa-3x text-gray-300 mb-3"></i>
                    <p class="mb-0 text-gray-800">Apakah Anda yakin ingin menghapus data kategori buku ini?</p>
                    <small class="text-danger">Data yang dihapus tidak dapat dikembalikan.</small>
                </div>

                <div class="card bg-light border-0 p-3" style="border-radius: 10px;">
                    <div class="row mb-2">
                        <div class="col-4 font-weight-bold text-navy" style="color: #1B2F58;">Kategori Buku</div>
                        <div class="col-8">: {{ $kategoris->nama_kategori }}</div>
                    </div>
                </div>
            </div>


            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal" style="border-radius: 8px;">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                
                <form action="{{ route('kategori.destroy', $kategoris->id) }}" method="POST">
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