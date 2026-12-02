{{-- resources/views/admin/cabor/partials/_spesialis_list_modal.blade.php --}}

@foreach ($cabor->nomors as $nomor)

<div class="modal fade" id="listSpesialisModal-{{ $nomor->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content shadow-sm">

            {{-- HEADER --}}
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fw-bold">
                    <i class="fa fa-layer-group me-2 text-primary"></i>
                    Spesialis – {{ $nomor->no_cabor }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="card border-0 mb-3">
                    <div class="card-body p-3">
                        <form action="{{ route('admin.cabor.spesialis.store', $nomor->id) }}"
                              method="POST">

                            @csrf
                            <label class="form-label fw-semibold">Tambah Spesialis Baru</label>
                            <div class="input-group">
                                <input type="text"
                                       name="spesialis"
                                       class="form-control"
                                       placeholder="Contoh: Ganda Putra, Campuran, Putri"
                                       required>
                                <button class="btn btn-success px-4">
                                    <i class="fa fa-plus me-1"></i> Tambah
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Spesialis</th>
                                <th style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($nomor->spesialis as $sp)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $sp->spesialis }}</td>
                                <td class="text-center">
                                    <div class="btn-group">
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
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">
                                    <i class="fa fa-info-circle me-1"></i>
                                    Belum ada spesialis.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

@endforeach
