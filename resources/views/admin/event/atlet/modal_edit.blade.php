{{-- resources/views/admin/event/atlet/modal_edit.blade.php --}}

<div class="modal fade" id="modalEdit{{ $row->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">

        <form action="{{ route('admin.event.atlet.update', $row->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-content">

                <div class="modal-header bg-warning">
                    <h5 class="modal-title">
                        Edit Atlet — {{ $row->atlet->nama_lengkap }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="fw-bold">Medali</label>
                        <select name="medali" class="form-select">
                            <option value="none"     {{ $row->medali=='none'?'selected':'' }}>Tidak Ada</option>
                            <option value="emas"     {{ $row->medali=='emas'?'selected':'' }}>Emas</option>
                            <option value="perak"    {{ $row->medali=='perak'?'selected':'' }}>Perak</option>
                            <option value="perunggu" {{ $row->medali=='perunggu'?'selected':'' }}>Perunggu</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Nilai</label>
                        <input type="text"
                            name="nilai"
                            class="form-control"
                            value="{{ $row->nilai }}"
                            placeholder="Contoh: 9.21 / 56 Poin / 700">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-warning">
                        <i class="fa fa-save me-1"></i> Update
                    </button>
                </div>

            </div>

        </form>

    </div>
</div>
