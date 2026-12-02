{{-- resources/views/admin/cabor/partials/_spesialis_modals.blade.php --}}

@foreach ($cabor->nomors as $nomor)

    <div class="modal fade" id="listSpesialisModal-{{ $nomor->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Spesialis untuk: {{ $nomor->no_cabor }}</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <form action="{{ route('admin.cabor.spesialis.store', $nomor->id) }}"
                          method="POST" class="mb-3">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="spesialis" class="form-control" placeholder="Tambah spesialis..." required>
                            <button class="btn btn-success"><i class="fa fa-plus"></i></button>
                        </div>
                    </form>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nama Spesialis</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach ($nomor->spesialis as $sp)
                            <tr>
                                <td>{{ $sp->spesialis }}</td>

                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editSpesialisModal-{{ $sp->id }}">
                                        <i class="fa fa-edit"></i>
                                    </button>

                                    <form action="{{ route('admin.cabor.spesialis.destroy', $sp->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm-delete
                                          data-item-name="{{ $sp->spesialis }}">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="editSpesialisModal-{{ $sp->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('admin.cabor.spesialis.update', $sp->id) }}"
                                          method="POST" class="modal-content">

                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5>Edit Spesialis</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label>Nama Spesialis</label>
                                            <input type="text" name="spesialis"
                                                   class="form-control"
                                                   value="{{ $sp->spesialis }}" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            <button class="btn btn-primary">
                                                <i class="fa fa-save"></i> Simpan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>

            </div>
        </div>
    </div>

@endforeach
