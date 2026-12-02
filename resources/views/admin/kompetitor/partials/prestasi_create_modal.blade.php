{{-- resources/views/admin/kompetitor/partials/prestasi_create_modal.blade.php --}}
<div class="modal fade" id="addPrestasiModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <form action="{{ route('admin.kompetitor.prestasi.store', $kompetitor->id) }}"
              method="POST"
              class="modal-content shadow-lg border-0"
              id="formAddPrestasi">

            @csrf

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fa fa-trophy me-2"></i> Tambah Prestasi Kompetitor
                </h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <h6 class="fw-bold mb-3 text-primary border-bottom pb-1">
                    <i class="fa fa-list me-1"></i> Informasi Kejuaraan
                </h6>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori Kejuaraan</label>
                        <select name="rekam_jejak_kejuaraan_id"
                                id="kategori_add"
                                class="form-select"
                                required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($rekamKejuaraan as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kejuaraan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Kejuaraan</label>
                        <div class="input-group">
                            <select name="rekam_jejak_kejuaraan_jenis_id"
                                    id="jenis_add"
                                    class="form-select"
                                    required>
                                <option value="">-- Pilih Jenis --</option>
                            </select>

                            <button type="button"
                                    class="btn btn-outline-primary"
                                    id="btnShowManualAdd">
                                <i class="fa fa-plus"></i>
                            </button>
                        </div>
                        <small class="text-muted">Klik tombol + jika jenis belum tersedia.</small>
                    </div>

                </div>

                {{-- Jenis Baru --}}
                <div class="row mt-3 d-none" id="jenis_manual_group_add">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Tambah Jenis Baru</label>
                        <div class="input-group">
                            <input type="text"
                                   id="jenis_manual_add"
                                   class="form-control"
                                   placeholder="Contoh: Kejuaraan Asia Junior">

                            <button type="button" class="btn btn-success" id="btnTambahJenisAdd">
                                <i class="fa fa-check me-1"></i> Tambah
                            </button>

                            <button type="button" class="btn btn-secondary" id="btnCancelManualAdd">
                                Batal
                            </button>
                        </div>
                        <small class="text-muted">Jenis baru akan otomatis tersimpan.</small>
                    </div>
                </div>

                <h6 class="fw-bold mt-4 mb-3 text-primary border-bottom pb-1">
                    <i class="fa fa-calendar me-1"></i> Informasi Event
                </h6>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Event</label>
                        <input type="text" name="event" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tahun</label>
                        <input type="number" name="tahun" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tempat</label>
                        <input type="text" name="tempat" class="form-control" required>
                    </div>
                </div>

                <h6 class="fw-bold mt-4 mb-3 text-primary border-bottom pb-1">
                    <i class="fa fa-running me-1"></i> Cabor & Spesialisasi
                </h6>

                <div class="row g-3">

                    {{-- CABOR --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Cabor</label>
                        <select id="cabor_id_add" name="cabor_id" class="form-select" required>

                            {{-- default kompetitor --}}
                            @if($kompetitor->cabor_id)
                                <option value="{{ $kompetitor->cabor_id }}" selected>
                                    {{ $kompetitor->cabor?->nama_cabor }}
                                </option>
                            @else
                                <option value="">-- Pilih Cabor --</option>
                            @endif

                            @foreach($cabors as $c)
                                @if($c->id != $kompetitor->cabor_id)
                                    <option value="{{ $c->id }}">{{ $c->nama_cabor }}</option>
                                @endif
                            @endforeach

                        </select>
                    </div>

                    {{-- NOMOR --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nomor</label>
                        <select id="cabor_nomor_id_add" name="cabor_nomor_id" class="form-select" required>
                            @if($kompetitor->nomor)
                                <option value="{{ $kompetitor->nomor->id }}" selected>
                                    {{ $kompetitor->nomor->no_cabor }}
                                </option>
                            @else
                                <option value="">-- Pilih Nomor --</option>
                            @endif
                        </select>
                    </div>

                    {{-- SPESIALIS --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Spesialis</label>
                        <select id="cabor_spesialis_id_add" name="cabor_spesialis_id" class="form-select" required>
                            @if($kompetitor->spesialis)
                                <option value="{{ $kompetitor->spesialis->id }}" selected>
                                    {{ $kompetitor->spesialis->spesialis }}
                                </option>
                            @else
                                <option value="">-- Pilih Spesialis --</option>
                            @endif
                        </select>
                    </div>

                </div>

                <h6 class="fw-bold mt-4 mb-3 text-primary border-bottom pb-1">
                    <i class="fa fa-medal me-1"></i> Hasil Prestasi
                </h6>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prestasi</label>
                        <select name="prestasi" class="form-select" required>
                            <option value="">-- Pilih Prestasi --</option>
                            <option value="Emas">🥇 Emas</option>
                            <option value="Perak">🥈 Perak</option>
                            <option value="Perunggu">🥉 Perunggu</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control"></textarea>
                    </div>

                </div>

            </div>

            <div class="modal-footer bg-light">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fa fa-times me-1"></i> Tutup
                </button>
                <button class="btn btn-primary">
                    <i class="fa fa-save me-1"></i> Simpan
                </button>
            </div>

        </form>
    </div>
</div>
