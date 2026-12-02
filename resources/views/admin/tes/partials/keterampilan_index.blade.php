{{-- resources/views/admin/tes/partials/keterampilan_index.blade.php --}}

<style>
    .sidebar-cabor {
        height: 100%;
        border-right: 1px solid #ddd;
        padding-right: 10px;
    }
    .sidebar-cabor .list-group-item {
        font-size: 0.85rem;
        cursor: pointer;
    }
</style>

<div class="row">

    <div class="col-md-3">
        <div class="sidebar-cabor">
            <h6 class="fw-bold mb-2">Cabang Olahraga</h6>

            <div class="list-group">
                @foreach ($cabors as $c)
                    <a href="{{ route('admin.tes.index', [
                        'tab'     => 'keterampilan',
                        'cabor_id'=> $c->id,
                        'gender'  => $gender
                    ]) }}"
                       class="list-group-item list-group-item-action
                       {{ $c->id == $caborId ? 'active' : '' }}">
                        {{ $c->nama_cabor }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-9">

        <h5 class="fw-bold mb-3">
            Tes Keterampilan — {{ $cabors->find($caborId)->nama_cabor ?? '' }}
        </h5>

        <div class="btn-group mb-3">
            <a href="{{ route('admin.tes.index', ['tab' => 'keterampilan', 'cabor_id' => $caborId, 'gender' => 'putra']) }}"
               class="btn btn-sm {{ $gender=='putra' ? 'btn-primary':'btn-outline-primary' }}">
                Putra
            </a>

            <a href="{{ route('admin.tes.index', ['tab' => 'keterampilan', 'cabor_id' => $caborId, 'gender' => 'putri']) }}"
               class="btn btn-sm {{ $gender=='putri' ? 'btn-primary':'btn-outline-primary' }}">
                Putri
            </a>
        </div>

        <button class="btn btn-primary btn-sm float-end mb-3"
                data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fa fa-plus"></i> Tambah Keterampilan
        </button>

        <div class="card shadow-sm">
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Keterampilan</th>
                                <th width="15%">Satuan</th>
                                <th width="15%">Gender</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($keterampilan as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama_keterampilan }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ $item->satuan ?? '-' }}</span>
                                    </td>
                                    <td class="text-center">{{ ucfirst($item->gender) }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-warning btn-sm" onclick='openEditModal(@json($item))'>
                                            <i class="fa fa-edit"></i>
                                        </button>

                                        <form action="{{ route('admin.tes.keterampilan.destroy', $item->id) }}"
                                              method="POST" class="d-inline"
                                              data-confirm-delete data-item-name="{{ $item->nama_keterampilan }}">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">
                                        <i class="fa fa-info-circle"></i> Belum ada keterampilan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.tes.keterampilan.store') }}" method="POST">
                @csrf
                <input type="hidden" name="cabor_id" value="{{ $caborId }}">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Keterampilan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Keterampilan</label>
                        <input type="text" name="nama_keterampilan" class="form-control" placeholder="Contoh: Dribble Bola" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Satuan Nilai</label>
                            <select name="satuan" class="form-select">
                                <option value="">-- Tidak Ada Satuan --</option>
                                <optgroup label="Akurasi / Kualitatif">
                                    <option value="Poin">Poin</option>
                                    <option value="Persen (%)">Persen (%)</option>
                                    <option value="Masuk">Target Masuk</option>
                                </optgroup>
                                <optgroup label="Waktu / Kecepatan">
                                    <option value="Detik">Detik (dtk / sec)</option>
                                    <option value="Menit">Menit</option>
                                    <option value="Jam">Jam</option>
                                </optgroup>
                                <optgroup label="Jumlah / Repetisi">
                                    <option value="Kali / Reps">Kali / Repetisi</option>
                                </optgroup>
                                <optgroup label="Jarak / Panjang">
                                    <option value="Meter (m)">Meter (m)</option>
                                    <option value="Centimeter (cm)">Centimeter (cm)</option>
                                    <option value="Milimeter (mm)">Milimeter (mm)</option>
                                    <option value="Kilometer (km)">Kilometer (km)</option>
                                </optgroup>
                                <optgroup label="Beban / Berat">
                                    <option value="Kilogram (kg)">Kilogram (kg)</option>
                                    <option value="Gram (g)">Gram (g)</option>
                                </optgroup>
                                <optgroup label="Lainnya">
                                    <option value="Level">Level</option>
                                    <option value="Balikan">Balikan (Bleep Test)</option>
                                    <option value="ml/kg/min">ml/kg/min (VO2Max)</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Gender</label>
                            <select name="gender" class="form-select" required>
                                <option value="putra" {{ $gender=='putra'?'selected':'' }}>Putra</option>
                                <option value="putri" {{ $gender=='putri'?'selected':'' }}>Putri</option>
                            </select>
                        </div>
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

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEdit" method="POST">
                @csrf @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Keterampilan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Keterampilan</label>
                        <input type="text" name="nama_keterampilan" id="edit_nama_keterampilan" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Satuan Nilai</label>
                            <select name="satuan" id="edit_satuan" class="form-select">
                                <option value="">-- Tidak Ada Satuan --</option>
                                <optgroup label="Akurasi / Kualitatif">
                                    <option value="Poin">Poin</option>
                                    <option value="Persen (%)">Persen (%)</option>
                                    <option value="Masuk">Target Masuk</option>
                                </optgroup>
                                <optgroup label="Waktu / Kecepatan">
                                    <option value="Detik">Detik (dtk / sec)</option>
                                    <option value="Menit">Menit</option>
                                    <option value="Jam">Jam</option>
                                </optgroup>
                                <optgroup label="Jumlah / Repetisi">
                                    <option value="Kali / Reps">Kali / Repetisi</option>
                                </optgroup>
                                <optgroup label="Jarak / Panjang">
                                    <option value="Meter (m)">Meter (m)</option>
                                    <option value="Centimeter (cm)">Centimeter (cm)</option>
                                    <option value="Milimeter (mm)">Milimeter (mm)</option>
                                    <option value="Kilometer (km)">Kilometer (km)</option>
                                </optgroup>
                                <optgroup label="Beban / Berat">
                                    <option value="Kilogram (kg)">Kilogram (kg)</option>
                                    <option value="Gram (g)">Gram (g)</option>
                                </optgroup>
                                <optgroup label="Lainnya">
                                    <option value="Level">Level</option>
                                    <option value="Balikan">Balikan (Bleep Test)</option>
                                    <option value="ml/kg/min">ml/kg/min (VO2Max)</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Gender</label>
                            <select name="gender" id="edit_gender" class="form-select" required>
                                <option value="putra">Putra</option>
                                <option value="putri">Putri</option>
                            </select>
                        </div>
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
        form.action = "{{ url('admin/tes/keterampilan') }}/" + item.id;

        document.getElementById('edit_nama_keterampilan').value = item.nama_keterampilan;
        document.getElementById('edit_gender').value = item.gender;
        
        const selectSatuan = document.getElementById('edit_satuan');
        selectSatuan.value = item.satuan || "";

        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    }
</script>