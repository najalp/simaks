{{-- resources/views/admin/tes/partials/item_index.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                @if($current_jenis)
                    <h4 class="fw-bold mb-1">
                        Item Tes — <span class="text-primary">{{ $current_jenis->nama_jenis }}</span>
                    </h4>

                    <small>
                        <a href="{{ route('admin.tes_kategori_jenis.index', ['kategori_id' => $current_jenis->tes_kategori_id]) }}"
                           class="text-decoration-none">
                            <i class="fa fa-arrow-left"></i> Kembali ke Jenis Tes
                        </a>
                    </small>

                @else
                    <h4 class="fw-bold mb-1">Manajemen Semua Item Tes</h4>
                    <small class="text-muted">Daftar seluruh item tes dari semua jenis.</small>
                @endif
            </div>

            <button type="button" class="btn btn-primary"
                    data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="fa fa-plus me-1"></i> Tambah Item Tes
            </button>
        </div>


        <div class="mb-3" style="max-width: 400px;">
            <form method="GET" action="{{ route('admin.tes_kategori_jenis_item.index') }}">
                @if($current_jenis)
                    <input type="hidden" name="jenis_id" value="{{ $current_jenis->id }}">
                @endif

                <div class="input-group">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Cari nama item...">

                    <button class="btn btn-secondary">
                        <i class="fa fa-search me-1"></i> Cari
                    </button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                <tr>
                    <th style="width: 60px">No</th>

                    @if(!$current_jenis)
                        <th style="width: 30%">Jenis Tes Induk</th>
                    @endif

                    <th>Nama Item Tes</th>
                    <th style="width: 150px">Aksi</th>
                </tr>
                </thead>

                <tbody>
                @forelse($items as $index => $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}
                        </td>

                        @if(!$current_jenis)
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $item->jenisTes->nama_jenis ?? '-' }}
                                </span>
                            </td>
                        @endif

                        <td class="fw-semibold">{{ $item->nama_item }}</td>

                        <td class="text-center">

                            <button type="button" class="btn btn-warning btn-sm me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $item->id }}">
                                <i class="fa fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.tes_kategori_jenis_item.destroy', $item->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  data-confirm-delete
                                  data-item-name="{{ $item->nama_item }}">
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
                                    <h5 class="modal-title fw-bold">Edit Item Tes</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <form action="{{ route('admin.tes_kategori_jenis_item.update', $item->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Jenis Tes Induk</label>
                                            <select class="form-select" name="tes_kategori_jenis_id" required>
                                                @foreach($list_jenis as $jenis)
                                                    <option value="{{ $jenis->id }}"
                                                            {{ $item->tes_kategori_jenis_id == $jenis->id ? 'selected' : '' }}>
                                                        {{ $jenis->nama_jenis }}
                                                        ({{ $jenis->kategori->nama_kategori ?? '-' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Nama Item Tes</label>
                                            <input type="text" name="nama_item" class="form-control"
                                                   value="{{ old('nama_item', $item->nama_item) }}" required>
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
                        <td colspan="{{ $current_jenis ? 3 : 4 }}"
                            class="text-center text-muted py-3">
                            <i class="fa fa-info-circle me-1"></i>
                            Belum ada data item tes.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>


<div class="modal fade" id="createModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">

                    @if($current_jenis)
                        Tambah Item ke: {{ $current_jenis->nama_jenis }}
                    @else
                        Tambah Item Tes Baru
                    @endif

                </h5>

                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.tes_kategori_jenis_item.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    @if($current_jenis)
                        <input type="hidden" name="tes_kategori_jenis_id" value="{{ $current_jenis->id }}">
                        <div class="alert alert-info py-2 mb-3">
                            Item akan ditambahkan ke:
                            <strong>{{ $current_jenis->nama_jenis }}</strong>
                        </div>

                    @else
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Jenis Tes</label>
                            <select class="form-select" name="tes_kategori_jenis_id" required>
                                <option value="" disabled selected>-- Pilih Jenis Tes --</option>
                                @foreach($list_jenis as $jenis)
                                    <option value="{{ $jenis->id }}">
                                        {{ $jenis->nama_jenis }}
                                        ({{ $jenis->kategori->nama_kategori ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif


                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Item Tes</label>
                        <input type="text"
                               name="nama_item"
                               class="form-control"
                               placeholder="Contoh: Daya ledak, Reaksi, Biceps"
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
