{{-- resources/views/admin/tes/partials/item_psikologi_index.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-1">Item Tes Psikologi — <span class="text-primary">{{ $current_kategori_psikologi->nama_kategori ?? 'Semua' }}</span></h4>
                <small><a href="{{ route('admin.tes.index', ['tab' => 'psikologi']) }}"><i class="fa fa-arrow-left"></i> Kembali ke Kategori Psikologi</a></small>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createItemPsiModal">
                <i class="fa fa-plus me-1"></i> Tambah Parameter
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Parameter Tes (Skala 1 - 4)</th>
                        <th style="width:150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items_psikologi as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $item->nama_item }}</td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editItemPsiModal{{ $item->id }}">
                                <i class="fa fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.tes.psikologi.item.destroy', $item->id) }}" method="POST" class="d-inline" data-confirm-delete data-item-name="{{ $item->nama_item }}">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="editItemPsiModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Parameter Psikologi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.tes.psikologi.item.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="fw-semibold">Nama Parameter</label>
                                            <input type="text" name="nama_item" value="{{ old('nama_item', $item->nama_item) }}" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-3 text-muted">Belum ada parameter untuk kategori ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="createItemPsiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Parameter Psikologi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.tes.psikologi.item.store') }}" method="POST">
                @csrf
                <input type="hidden" name="tes_psikologi_id" value="{{ $current_kategori_psikologi->id }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-semibold">Nama Parameter</label>
                        <input type="text" name="nama_item" class="form-control" placeholder="Contoh: Kemampuan Berpikir atau Motivasi" required>
                        <small class="text-muted">Parameter ini akan dinilai menggunakan skala 1 (Kurang) hingga 4 (Baik).</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Parameter</button>
                </div>
            </form>
        </div>
    </div>
</div>