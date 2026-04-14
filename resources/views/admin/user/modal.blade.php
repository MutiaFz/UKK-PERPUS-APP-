<div class="modal fade" id="exampleModal{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel{{ $user->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 15px; overflow: hidden; border: none;">
            
            <div class="modal-header" style="background-color: #1B2F58; color: white;">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel{{ $user->id }}">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <i class="fas fa-user-times fa-3x text-gray-300 mb-3"></i>
                    <p class="mb-0 text-gray-800">Apakah Anda yakin ingin menghapus data anggota ini?</p>
                    <small class="text-danger">Data yang dihapus tidak dapat dikembalikan.</small>
                </div>

                <div class="card bg-light border-0 p-3" style="border-radius: 10px;">
                    <div class="row mb-2">
                        <div class="col-4 font-weight-bold text-navy" style="color: #1B2F58;">Nama</div>
                        <div class="col-8">: {{ $user->anggota->nama ?? $user->name }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 font-weight-bold" style="color: #1B2F58;">Status</div>
                        <div class="col-8">
                            : 
                            @if($user->role == 'admin')
                                <span class="badge badge-danger">Administrator</span>
                            @else
                                <span class="badge" style="background-color: #1B2F58; color: white;">
                                    {{ $user->anggota->kelas ?? 'Siswa' }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4 font-weight-bold" style="color: #1B2F58;">Email</div>
                        <div class="col-8 text-break">: {{ $user->email }}</div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal" style="border-radius: 8px;">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                
                <form action="{{ route('user.destroy', $user->id) }}" method="POST">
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