{{-- resources/views/admin/tes/partials/psikologi_index.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-1">Daftar Kategori Tes Psikologi</h4>
                <small class="text-muted">Pengaturan kelompok pemeriksaan psikologi atlet.</small>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPsikologiModal">
                <i class="fa fa-plus me-1"></i> Tambah Kategori
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Nama Kategori Psikologi</th>
                        <th style="width:200px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori_psikologi as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $item->nama_kategori }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.tes.index', ['tab' => 'psikologi', 'show' => 'psikologi_item', 'psikologi_id' => $item->id]) }}"
                               class="btn btn-info btn-sm me-1 text-white" title="Lihat Parameter Tes">
                                <i class="fa fa-eye"></i>
                            </a>

                            <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editPsikologi{{ $item->id }}">
                                <i class="fa fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.tes.psikologi.destroy', $item->id) }}" method="POST" class="d-inline" data-confirm-delete data-item-name="{{ $item->nama_kategori }}">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="editPsikologi{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Kategori Psikologi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.tes.psikologi.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="fw-semibold">Nama Kategori</label>
                                            <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $item->nama_kategori) }}" class="form-control" required>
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
                        <td colspan="3" class="text-center py-3 text-muted">Belum ada data kategori psikologi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="createPsikologiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kategori Tes Psikologi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.tes.psikologi.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-semibold">Nama Kategori Psikologi</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Aspek Psikologi 2025" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>