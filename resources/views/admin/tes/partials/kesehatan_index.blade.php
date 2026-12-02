{{-- resources/views/admin/tes/partials/kesehatan_index.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-1">Daftar Kategori Tes Kesehatan</h4>
                <small class="text-muted"> Pengaturan kelompok pemeriksaan medis atlet. </small>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createKesehatanModal">
                <i class="fa fa-plus me-1"></i> Tambah Kategori
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Nama Kategori Kesehatan</th>
                        <th style="width:200px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori_kesehatan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $item->nama_kategori }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.tes.index', ['tab' => 'kesehatan', 'show' => 'kesehatan_item', 'kesehatan_id' => $item->id]) }}"
                               class="btn btn-info btn-sm me-1 text-white" title="Lihat Parameter Tes">
                                <i class="fa fa-eye"></i>
                            </a>

                            <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editKesehatan{{ $item->id }}">
                                <i class="fa fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.tes.kesehatan.destroy', $item->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  data-confirm-delete
                                  data-item-name="{{ $item->nama_kategori }}">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="editKesehatan{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Kategori Tes Kesehatan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.tes.kesehatan.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="fw-semibold">Nama Kategori</label>
                                            <input type="text" name="nama_kategori" 
                                                   value="{{ old('nama_kategori', $item->nama_kategori) }}" 
                                                   class="form-control" required>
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
                        <td colspan="3" class="text-center py-3 text-muted">
                            <i class="fa fa-info-circle me-1"></i> Belum ada data kategori kesehatan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="createKesehatanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kategori Tes Kesehatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.tes.kesehatan.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-semibold">Nama Kategori Kesehatan</label>
                        <input type="text" name="nama_kategori" class="form-control" 
                               placeholder="Contoh: Medical Check-Up atau Tekanan Darah" 
                               value="{{ old('nama_kategori') }}" required>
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