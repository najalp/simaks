{{-- resources/views/admin/cabor/partials/_nomor_edit_modal.blade.php --}}

@foreach ($cabor->nomors as $nomor)
<div class="modal fade" id="editNomorModal-{{ $nomor->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.cabor.nomor.update', $nomor->id) }}"
              method="POST" class="modal-content">
            
            @csrf
            @method('PUT')

            <div class="modal-header">
                <h5 class="modal-title">Edit Nomor Cabor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Nomor Cabor</label>
                <input type="text"
                       name="no_cabor"
                       value="{{ $nomor->no_cabor }}"
                       class="form-control"
                       required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>

                <button class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan
                </button>
            </div>

        </form>
    </div>
</div>
@endforeach
