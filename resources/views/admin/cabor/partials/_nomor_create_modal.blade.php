{{-- resources/views/admin/cabor/partials/_nomor_create_modal.blade.php --}}

<div class="modal fade" id="addNomorModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.cabor.nomor.store', $cabor->id) }}" 
              method="POST" 
              class="modal-content">

            @csrf

            <div class="modal-header">
                <h5 class="modal-title">Tambah Nomor Cabor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <label class="form-label">Nama Nomor Cabor</label>
                <input type="text"
                       name="no_cabor"
                       class="form-control"
                       placeholder="Contoh: Ganda Putra"
                       required>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>

                <button class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan
                </button>
            </div>

        </form>
    </div>
</div>
