{{-- resources/views/admin/tes/partials/item_kesehatan_index.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-1">Item Tes Kesehatan — <span class="text-primary">{{ $current_kategori_kesehatan->nama_kategori ?? 'Semua' }}</span></h4>
                <small><a href="{{ route('admin.tes.index', ['tab' => 'kesehatan']) }}"><i class="fa fa-arrow-left"></i> Kembali ke Kategori Kesehatan</a></small>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createItemModal">
                <i class="fa fa-plus me-1"></i> Tambah Parameter
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Parameter Tes</th>
                        <th>Satuan</th>
                        <th>Tipe / Aturan (Logic)</th>
                        <th style="width:150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items_kesehatan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $item->nama_item }}</td>
                        <td class="text-center">
                            @if($item->satuan)
                                <span class="badge bg-light text-dark border">{{ $item->satuan }}</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $item->tipe_input == 'number' ? 'bg-info' : 'bg-secondary' }}">{{ strtoupper($item->tipe_input) }}</span>
                            @if($item->auto_logic)
                                <div class="small mt-1 text-success"><i class="fas fa-magic"></i> Auto-Logic Aktif</div>
                            @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editItemModal{{ $item->id }}">
                                <i class="fa fa-edit"></i>
                            </button>
                            
                            <form action="{{ route('admin.tes.kesehatan.item.destroy', $item->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  data-confirm-delete
                                  data-item-name="{{ $item->nama_item }}">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="editItemModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Parameter Kesehatan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.tes.kesehatan.item.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="fw-semibold">Nama Parameter</label>
                                            <input type="text" name="nama_item" value="{{ old('nama_item', $item->nama_item) }}" class="form-control" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <label class="fw-semibold">Tipe Input</label>
                                                <select name="tipe_input" class="form-select">
                                                    <option value="text" {{ $item->tipe_input == 'text' ? 'selected' : '' }}>Teks (Bebas / 120/80)</option>
                                                    <option value="number" {{ $item->tipe_input == 'number' ? 'selected' : '' }}>Angka Saja (Cth: 80)</option>
                                                </select>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <label class="fw-semibold">Satuan Default</label>
                                                <input type="text" name="satuan" value="{{ old('satuan', $item->satuan) }}" class="form-control" placeholder="Cth: mg/dl">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-semibold">Aturan Auto-Interpretasi (Format JSON opsional)</label>
                                            <textarea name="auto_logic" class="form-control font-monospace" rows="3" placeholder='Cth: {"<50": "Bradikardia", ">100": "Takikardia"}'>{{ old('auto_logic', $item->auto_logic) }}</textarea>
                                            <small class="text-muted">Kosongkan jika tidak ada. Hanya untuk admin tingkat lanjut.</small>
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
                        <td colspan="5" class="text-center py-3 text-muted">
                            <i class="fa fa-info-circle me-1"></i> Belum ada item untuk kategori ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="createItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Parameter Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.tes.kesehatan.item.store') }}" method="POST">
                @csrf
                <input type="hidden" name="tes_kesehatan_id" value="{{ $current_kategori_kesehatan->id }}">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-semibold">Nama Parameter</label>
                        <input type="text" name="nama_item" class="form-control" placeholder="Cth: Denyut Nadi, EKG, BMI" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="fw-semibold">Tipe Input</label>
                            <select name="tipe_input" class="form-select">
                                <option value="text">Teks Bebas / Simbol</option>
                                <option value="number">Hanya Angka Murni</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="fw-semibold">Satuan Default</label>
                            <input type="text" name="satuan" class="form-control" placeholder="Cth: BPM">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-semibold">Aturan Auto-Interpretasi (Format JSON Opsional)</label>
                        <textarea name="auto_logic" class="form-control font-monospace" rows="3" placeholder='Cth untuk Nadi: {"<50": "Bradikardia", ">100": "Takikardia", "default": "Normal"}'></textarea>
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