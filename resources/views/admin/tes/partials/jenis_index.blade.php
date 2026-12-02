{{-- resources/views/admin/tes/partials/jenis_index.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                @if($current_kategori)
                    <h4 class="fw-bold mb-1">
                        Jenis Tes — <span class="text-primary">{{ $current_kategori->nama_kategori }}</span>
                    </h4>

                    <small>
                        <a href="{{ route('admin.tes.index', ['tab' => 'umum']) }}"
                           class="text-decoration-none">
                            <i class="fa fa-arrow-left"></i> Kembali ke Kategori Utama
                        </a>
                    </small>

                @else
                    <h4 class="fw-bold mb-1">Manajemen Semua Jenis Tes</h4>
                    <small class="text-muted">Daftar seluruh jenis tes dari semua kategori.</small>
                @endif
            </div>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="fa fa-plus me-1"></i> Tambah Jenis Tes
            </button>
        </div>


        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form method="GET" action="{{ route('admin.tes_kategori_jenis.index') }}" class="mb-3">
            
            @if($current_kategori)
                <input type="hidden" name="kategori_id" value="{{ $current_kategori->id }}">
            @endif

            <div class="row g-2">
                <div class="col-md-6">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="Cari nama jenis tes...">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-secondary w-100">
                        Cari
                    </button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width:60px">No</th>

                        @if(!$current_kategori)
                            <th style="width:25%">Kategori Induk</th>
                        @endif

                        <th>Nama Jenis Tes</th>
                        <th style="width:200px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jenis_tes as $index => $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration + ($jenis_tes->currentPage() - 1) * $jenis_tes->perPage() }}
                        </td>

                        @if(!$current_kategori)
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                        @endif

                        <td class="fw-semibold">{{ $item->nama_jenis }}</td>

                        <td class="text-center">

                            <a href="{{ route('admin.tes_kategori_jenis_item.index', ['jenis_id' => $item->id]) }}"
                               class="btn btn-info btn-sm text-white me-1">
                                <i class="fa fa-eye"></i>
                            </a>

                            <button class="btn btn-warning btn-sm me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $item->id }}">
                                <i class="fa fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.tes_kategori_jenis.destroy', $item->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  data-confirm-delete
                                  data-item-name="{{ $item->nama_jenis }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>

                    </tr>

                    {{-- MODAL EDIT --}}
                    <div class="modal fade" id="editModal{{ $item->id }}">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Jenis Tes</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <form action="{{ route('admin.tes_kategori_jenis.update', $item->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-body">

                                        <label class="fw-semibold">Kategori</label>
                                        <p class="border rounded p-2 fw-bold">
                                            {{ $item->kategori->nama_kategori ?? 'Tidak ditemukan' }}
                                        </p>
                                        <input type="hidden" name="tes_kategori_id" value="{{ $item->tes_kategori_id }}">

                                        <div class="mt-3">
                                            <label class="fw-semibold">Nama Jenis Tes</label>
                                            <input type="text"
                                                   class="form-control"
                                                   name="nama_jenis"
                                                   value="{{ old('nama_jenis', $item->nama_jenis) }}"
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
                            <td colspan="{{ $current_kategori ? 3 : 4 }}" class="text-center text-muted py-3">
                                <i class="fa fa-info-circle me-1"></i> Belum ada data jenis tes.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-end">
            {{ $jenis_tes->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>


{{-- MODAL CREATE --}}
<div class="modal fade" id="createModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">

                    @if($current_kategori)
                        Tambah ke: {{ $current_kategori->nama_kategori }}
                    @else
                        Tambah Jenis Tes Baru
                    @endif

                </h5>

                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.tes_kategori_jenis.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    @if($current_kategori)
                        <input type="hidden" name="tes_kategori_id" value="{{ $current_kategori->id }}">
                        <div class="alert alert-info">
                            Item akan ditambahkan ke kategori:
                            <strong>{{ $current_kategori->nama_kategori }}</strong>
                        </div>

                    @else
                        <div class="mb-3">
                            <label class="fw-semibold">Pilih Kategori</label>
                            <select class="form-select" name="tes_kategori_id" required>
                                <option value="" disabled selected>-- Pilih Kategori --</option>
                                @foreach($list_kategori as $kategori)
                                    <option value="{{ $kategori->id }}">
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="fw-semibold">Nama Jenis Tes</label>
                        <input type="text"
                               class="form-control"
                               name="nama_jenis"
                               value="{{ old('nama_jenis') }}"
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
