{{-- resources/views/admin/kompetitor/partials/prestasi_edit_modal.blade.php --}}
<div class="modal fade" id="editPrestasiModal-{{ $p->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">

        <form action="{{ route('admin.kompetitor.prestasi.update', $p->id) }}"
              method="POST"
              class="modal-content shadow-lg border-0 form-edit-prestasi"
              data-id="{{ $p->id }}">

            @csrf
            @method('PUT')

            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fa fa-edit me-2"></i> Edit Prestasi Kompetitor
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <h6 class="fw-bold mb-3 text-warning border-bottom pb-1">
                    <i class="fa fa-list me-1"></i> Informasi Kejuaraan
                </h6>

                <div class="row g-3">

                    {{-- KATEGORI --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori Kejuaraan</label>
                        <select name="rekam_jejak_kejuaraan_id"
                                id="kategori_edit_{{ $p->id }}"
                                class="form-select kategori-edit"
                                data-id="{{ $p->id }}"
                                required>

                            <option value="">-- Pilih Kategori --</option>

                            @foreach($rekamKejuaraan as $k)
                                <option value="{{ $k->id }}"
                                    {{ $p->rekam_jejak_kejuaraan_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kejuaraan }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- JENIS --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Kejuaraan</label>
                        <div class="input-group">

                            <select name="rekam_jejak_kejuaraan_jenis_id"
                                    id="jenis_edit_{{ $p->id }}"
                                    class="form-select jenis-edit"
                                    data-id="{{ $p->id }}"
                                    required>
                                <option value="">-- Pilih Jenis --</option>
                                {{-- diisi oleh JS --}}
                            </select>

                            <button type="button"
                                    class="btn btn-outline-warning btnShowManualEdit"
                                    data-id="{{ $p->id }}">
                                <i class="fa fa-plus"></i>
                            </button>

                        </div>

                        <small class="text-muted">Jika jenis tidak ada, klik tombol + untuk menambah.</small>
                    </div>

                </div>

                {{-- INPUT MANUAL --}}
                <div class="row mt-3 d-none" id="jenis_manual_group_edit_{{ $p->id }}">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Nama Jenis Baru</label>

                        <div class="input-group">
                            <input type="text"
                                   id="jenis_manual_edit_{{ $p->id }}"
                                   class="form-control"
                                   placeholder="Contoh: Kejuaraan Asia Junior">

                            <button type="button"
                                    class="btn btn-success btnTambahJenisEdit"
                                    data-id="{{ $p->id }}">
                                <i class="fa fa-check me-1"></i> Tambah
                            </button>

                            <button type="button"
                                    class="btn btn-secondary btnCancelManualEdit"
                                    data-id="{{ $p->id }}">
                                Batal
                            </button>
                        </div>

                        <small class="text-muted">Jenis baru akan otomatis tersimpan dan dipilih.</small>
                    </div>
                </div>

                {{-- EVENT --}}
                <h6 class="fw-bold mt-4 mb-3 text-warning border-bottom pb-1">
                    <i class="fa fa-calendar me-1"></i> Informasi Event
                </h6>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Event</label>
                        <input type="text"
                               name="event"
                               value="{{ $p->event }}"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tahun</label>
                        <input type="number"
                               name="tahun"
                               value="{{ $p->tahun }}"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tempat</label>
                        <input type="text"
                               name="tempat"
                               value="{{ $p->tempat }}"
                               class="form-control"
                               required>
                    </div>

                </div>

                {{-- CABOR --}}
                <h6 class="fw-bold mt-4 mb-3 text-warning border-bottom pb-1">
                    <i class="fa fa-running me-1"></i> Cabor & Spesialisasi
                </h6>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Cabor</label>
                        <select id="cabor_id_edit_{{ $p->id }}"
                                name="cabor_id"
                                class="form-select"
                                required>
                            <option value="">-- Pilih Cabor --</option>

                            @foreach($cabors as $c)
                                <option value="{{ $c->id }}"
                                    {{ $p->cabor_id == $c->id ? 'selected' : '' }}>
                                    {{ $c->nama_cabor }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nomor</label>
                        <select id="cabor_nomor_id_edit_{{ $p->id }}"
                                name="cabor_nomor_id"
                                class="form-select"
                                required>

                            @if(!$p->nomorCabor)
                                <option value="{{ $p->cabor_nomor_id }}" selected>
                                    (Nomor tidak ditemukan - ID {{ $p->cabor_nomor_id }})
                                </option>
                            @else
                                <option value="{{ $p->cabor_nomor_id }}" selected>
                                    {{ $p->nomorCabor?->no_cabor }}
                                </option>
                            @endif

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Spesialis</label>
                        <select id="cabor_spesialis_id_edit_{{ $p->id }}"
                                name="cabor_spesialis_id"
                                class="form-select"
                                required>

                            @if(!$p->spesialisCabor)
                                <option value="{{ $p->cabor_spesialis_id }}" selected>
                                    (Spesialis tidak ditemukan - ID {{ $p->cabor_spesialis_id }})
                                </option>
                            @else
                                <option value="{{ $p->cabor_spesialis_id }}" selected>
                                    {{ $p->spesialisCabor?->spesialis }}
                                </option>
                            @endif

                        </select>
                    </div>

                </div>

                {{-- PRESTASI --}}
                <h6 class="fw-bold mt-4 mb-3 text-warning border-bottom pb-1">
                    <i class="fa fa-medal me-1"></i> Hasil Prestasi
                </h6>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prestasi</label>
                        <select name="prestasi" class="form-select" required>
                            <option value="">-- Pilih Prestasi --</option>
                            <option value="Emas" {{ $p->prestasi == 'Emas' ? 'selected' : '' }}>🥇 Emas</option>
                            <option value="Perak" {{ $p->prestasi == 'Perak' ? 'selected' : '' }}>🥈 Perak</option>
                            <option value="Perunggu" {{ $p->prestasi == 'Perunggu' ? 'selected' : '' }}>🥉 Perunggu</option>
                        </select>

                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control">{{ $p->catatan }}</textarea>
                    </div>

                </div>

            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fa fa-times me-1"></i> Tutup
                </button>

                <button class="btn btn-warning">
                    <i class="fa fa-save me-1"></i> Update
                </button>
            </div>

        </form>
    </div>
</div>
