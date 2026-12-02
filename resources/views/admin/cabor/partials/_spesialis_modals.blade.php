{{-- resources/views/admin/cabor/partials/_spesialis_modals.blade.php --}}

@foreach ($cabor->nomors as $nomor)
    @foreach ($nomor->spesialis as $sp)
        <div class="modal fade" id="editSpesialisModal-{{ $sp->id }}" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('admin.cabor.spesialis.update', $sp->id) }}"
                      method="POST"
                      class="modal-content">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Spesialis</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <label class="form-label">Nama Spesialis</label>
                        <input type="text"
                               name="spesialis"
                               value="{{ $sp->spesialis }}"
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
@endforeach
