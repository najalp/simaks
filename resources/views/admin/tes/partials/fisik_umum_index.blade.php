{{-- resources/views/admin/tes/partials/fisik_umum_index.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-1">Daftar Kategori Tes Fisik Umum</h4>
                <small class="text-muted">
                    Pengaturan kategori untuk tes fisik umum.
                </small>
            </div>

            <button type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#createModal">
                <i class="fa fa-plus me-1"></i> Tambah Kategori
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Nama Kategori</th>
                        <th style="width:200px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategori as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $item->nama_kategori }}</td>

                        <td class="text-center">

                            {{-- VIEW ITEM --}}
                            <a href="{{ route('admin.tes.index', [
                                'tab'  => 'fisik_umum',
                                'show' => 'fisik_umum_item',
                                'fisik_umum_id' => $item->id
                            ]) }}"
                               class="btn btn-info btn-sm me-1 text-white"
                               title="Lihat Item Tes Fisik Umum">
                                <i class="fa fa-eye"></i>
                            </a>

                            <button type="button"
                                    class="btn btn-warning btn-sm me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $item->id }}">
                                <i class="fa fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.tes.fisik_umum.destroy', $item->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  data-confirm-delete
                                  data-item-name="{{ $item->nama_kategori }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>

                        </td>
                    </tr>

                    <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Kategori Tes Fisik Umum</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <form action="{{ route('admin.tes.fisik_umum.update', $item->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="fw-semibold">Nama Kategori</label>
                                            <input type="text"
                                                   name="nama_kategori"
                                                   value="{{ old('nama_kategori', $item->nama_kategori) }}"
                                                   class="form-control"
                                                   required>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button class="btn btn-primary">Update</button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-3">
                            <i class="fa fa-info-circle me-1"></i>
                            Belum ada data kategori tes fisik umum.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>


<div class="modal fade" id="createModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kategori Tes Fisik Umum</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.tes.fisik_umum.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="fw-semibold">Nama Kategori</label>
                        <input type="text"
                               class="form-control"
                               name="nama_kategori"
                               placeholder="Contoh: Tes Daya Tahan"
                               value="{{ old('nama_kategori') }}"
                               required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>
