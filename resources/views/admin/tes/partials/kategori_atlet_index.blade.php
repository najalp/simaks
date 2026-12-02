{{-- resources/views/admin/tes/partials/kategori_atlet_index.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h4 class="mb-0">
            <i class="fa fa-users me-2 text-primary"></i> Kategori Atlet
        </h4>

        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddKategori">
            <i class="fa fa-plus"></i> Tambah Kategori
        </button>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th width="50">No</th>
                        <th width="80">ID</th> 
                        <th>Nama Kategori</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategoriAtlet as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">{{ $item->id }}</td>

                            <td class="text-start fw-semibold">{{ $item->nama_kategori }}</td>

                            <td>
                                <div class="btn-group">

                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditKategori{{ $item->id }}">
                                        <i class="fa fa-edit"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEditKategori{{ $item->id }}">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('admin.tes.kategori_atlet.update', $item->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Edit Kategori Atlet</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <label class="form-label">Nama Kategori</label>
                                            <input type="text" name="nama_kategori"
                                                   value="{{ $item->nama_kategori }}"
                                                   class="form-control" required>
                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-primary">Simpan</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="4" class="text-muted py-3">
                                Belum ada kategori atlet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>


<div class="modal fade" id="modalAddKategori">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.tes.kategori_atlet.store') }}">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5>Tambah Kategori Atlet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" required>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </div>

        </form>
    </div>
</div>
