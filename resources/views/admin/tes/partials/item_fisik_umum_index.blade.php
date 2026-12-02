{{-- resources/views/admin/tes/partials/item_fisik_umum_index.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                @if($current_kategori)
                    <h4 class="fw-bold mb-1">
                        Item Tes Fisik Umum —
                        <span class="text-primary">{{ $current_kategori->nama_kategori }}</span>
                    </h4>

                    <small>
                        <a href="{{ route('admin.tes.index', ['tab' => 'fisik_umum']) }}"
                           class="text-decoration-none">
                            <i class="fa fa-arrow-left"></i> Kembali ke Kategori Tes Fisik Umum
                        </a>
                    </small>
                @else
                    <h4 class="fw-bold mb-1">Semua Item Tes Fisik Umum</h4>
                    <small class="text-muted">Daftar seluruh item dari semua kategori.</small>
                @endif
            </div>

            @if($current_kategori)
            <button type="button" class="btn btn-primary"
                    data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="fa fa-plus me-1"></i> Tambah Item
            </button>
            @endif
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

        <form method="GET" action="{{ route('admin.tes.fisik_umum.item.index') }}" class="mb-3" style="max-width:450px;">
            @if($current_kategori)
                <input type="hidden" name="fisik_umum_id" value="{{ $current_kategori->id }}">
            @endif
            <div class="input-group">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama item...">
                <button class="btn btn-secondary">
                    <i class="fa fa-search me-1"></i> Cari
                </button>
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
                        <th>Nama Item Tes</th>
                        <th style="width:15%">Satuan</th>
                        <th style="width:150px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        @if(!$current_kategori)
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                        @endif

                        <td class="fw-semibold">{{ $item->nama_item }}</td>
                        <td class="text-center">
                            <span class="badge bg-secondary">{{ $item->satuan ?? '-' }}</span>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-warning btn-sm me-1" onclick='openEditModal(@json($item))'>
                                <i class="fa fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.tes.fisik_umum.item.destroy', $item->id) }}"
                                  method="POST" class="d-inline"
                                  data-confirm-delete data-item-name="{{ $item->nama_item }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $current_kategori ? 4 : 5 }}" class="text-center text-muted py-3">
                                <i class="fa fa-info-circle me-1"></i> Belum ada item tes fisik umum.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@if($current_kategori)
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Item Tes Fisik Umum</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.tes.fisik_umum.item.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="tes_fisik_umum_id" value="{{ $current_kategori->id }}">
                    <div class="mb-3">
                        <label class="fw-semibold">Nama Item</label>
                        <input type="text" name="nama_item" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-semibold">Satuan Nilai</label>
                        <select name="satuan" class="form-select">
                            <option value="">-- Tidak Ada Satuan --</option>
                            <optgroup label="Waktu / Kecepatan">
                                <option value="Detik">Detik (dtk / sec)</option>
                                <option value="Menit">Menit</option>
                                <option value="Jam">Jam</option>
                            </optgroup>
                            <optgroup label="Jarak / Panjang">
                                <option value="Milimeter (mm)">Milimeter (mm)</option>
                                <option value="Centimeter (cm)">Centimeter (cm)</option>
                                <option value="Meter (m)">Meter (m)</option>
                                <option value="Kilometer (km)">Kilometer (km)</option>
                            </optgroup>
                            <optgroup label="Beban / Berat">
                                <option value="Gram (g)">Gram (g)</option>
                                <option value="Kilogram (kg)">Kilogram (kg)</option>
                            </optgroup>
                            <optgroup label="Jumlah / Repetisi">
                                <option value="Kali / Reps">Kali / Repetisi</option>
                                <option value="Balikan">Balikan (Bleep Test)</option>
                                <option value="Level">Level</option>
                            </optgroup>
                            <optgroup label="Kapasitas Aerobik">
                                <option value="ml/kg/min">ml/kg/min (VO2Max)</option>
                            </optgroup>
                            <optgroup label="Akurasi / Kualitatif">
                                <option value="Poin">Poin</option>
                                <option value="Persen (%)">Persen (%)</option>
                                <option value="Masuk">Target Masuk</option>
                            </optgroup>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" type="submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Item Tes Fisik Umum</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf @method('PATCH')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-semibold">Nama Item</label>
                        <input type="text" name="nama_item" id="edit_nama_item" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-semibold">Satuan Nilai</label>
                        <select name="satuan" id="edit_satuan" class="form-select">
                            <option value="">-- Tidak Ada Satuan --</option>
                            <optgroup label="Waktu / Kecepatan">
                                <option value="Detik">Detik (dtk / sec)</option>
                                <option value="Menit">Menit</option>
                                <option value="Jam">Jam</option>
                            </optgroup>
                            <optgroup label="Jarak / Panjang">
                                <option value="Milimeter (mm)">Milimeter (mm)</option>
                                <option value="Centimeter (cm)">Centimeter (cm)</option>
                                <option value="Meter (m)">Meter (m)</option>
                                <option value="Kilometer (km)">Kilometer (km)</option>
                            </optgroup>
                            <optgroup label="Beban / Berat">
                                <option value="Gram (g)">Gram (g)</option>
                                <option value="Kilogram (kg)">Kilogram (kg)</option>
                            </optgroup>
                            <optgroup label="Jumlah / Repetisi">
                                <option value="Kali / Reps">Kali / Repetisi</option>
                                <option value="Balikan">Balikan (Bleep Test)</option>
                                <option value="Level">Level</option>
                            </optgroup>
                            <optgroup label="Kapasitas Aerobik">
                                <option value="ml/kg/min">ml/kg/min (VO2Max)</option>
                            </optgroup>
                            <optgroup label="Akurasi / Kualitatif">
                                <option value="Poin">Poin</option>
                                <option value="Persen (%)">Persen (%)</option>
                                <option value="Masuk">Target Masuk</option>
                            </optgroup>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openEditModal(item) {
        const form = document.getElementById('formEdit');
        form.action = "{{ url('admin/tes/fisik-umum/item') }}/" + item.id;

        document.getElementById('edit_nama_item').value = item.nama_item;
        
        const selectSatuan = document.getElementById('edit_satuan');
        selectSatuan.value = item.satuan || "";

        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    }
</script>