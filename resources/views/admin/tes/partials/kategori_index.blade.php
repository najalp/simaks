{{-- resources/views/admin/tes/partials/kategori_index.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-1">Daftar Kategori Tes</h4>
                <small class="text-muted">
                    Pengaturan kategori untuk pengelompokan jenis tes fisik & kesehatan.
                </small>
            </div>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="fa fa-plus me-1"></i> Tambah Kategori
            </button>
        </div>

        <form method="GET" action="{{ route('admin.tes_kategori.index') }}" class="mb-3">
            <div class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                        placeholder="Cari nama kategori...">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">Cari</button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $index => $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $item->nama_kategori }}</td>
                        <td class="text-center">

                            <a href="{{ route('admin.tes_kategori_jenis.index', ['kategori_id' => $item->id]) }}" 
                                class="btn btn-info btn-sm me-1 text-white"
                                title="Lihat Jenis Tes">
                                    <i class="fa fa-eye"></i>
                            </a>

                            <button type="button" class="btn btn-warning btn-sm me-1" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editModal{{ $item->id }}"
                                    title="Edit">
                                <i class="fa fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.tes_kategori.destroy', $item->id) }}" 
                                method="POST" 
                                class="d-inline" 
                                data-confirm-delete 
                                data-item-name="{{ $item->nama_kategori }}">
                                
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>

                        </td>
                    </tr>

                    {{-- MODAL EDIT --}}
                    <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Kategori</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <form action="{{ route('admin.tes_kategori.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Nama Kategori</label>
                                            <input type="text" class="form-control"
                                                name="nama_kategori"
                                                value="{{ old('nama_kategori', $item->nama_kategori) }}"
                                                required>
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
                        <td colspan="3" class="text-center text-muted py-3">
                            <i class="fa fa-info-circle me-1"></i> Belum ada data kategori.
                        </td>
                    </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-end">
            {{ $kategori->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

{{-- MODAL CREATE --}}
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kategori Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.tes_kategori.store') }}" method="POST">
                @csrf
                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" class="form-control"
                            name="nama_kategori"
                            value="{{ old('nama_kategori') }}"
                            placeholder="Contoh: Antropometri"
                            required>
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
