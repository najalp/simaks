{{-- resources/views/admin/event/modal.blade.php --}}

<div class="modal fade" id="modalCreateEvent" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="{{ route('admin.event.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fa fa-plus me-2"></i> Tambah Event Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Event</label>
                        <input type="text" name="nama_event" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar Event</label>
                        <input type="file" name="gambar_event" class="form-control">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Jenis Kejuaraan</label>
                        <select class="form-select" id="createKejuaraan" required>
                            <option value="">-- Pilih Jenis Kejuaraan --</option>
                            @foreach ($groupedJenis as $idKej => $rows)
                                <option value="{{ $idKej }}">
                                    {{ $rows->first()->kejuaraan->nama_kejuaraan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Kategori Kejuaraan (Jenis Rekam Jejak)</label>
                        <select name="rekam_jejak_jenis_id" id="createJenis" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-times"></i> Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


@foreach ($events as $item)
<div class="modal fade" id="modalEditEvent{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="{{ route('admin.event.update', $item->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="fa fa-edit me-2"></i> Edit Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Event</label>
                        <input type="text" name="nama_event" value="{{ $item->nama_event }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar Event</label>
                        <input type="file" name="gambar_event" class="form-control">
                        @if ($item->gambar_event)
                            <small class="text-muted">Gambar saat ini:</small>
                            <img src="{{ asset('storage/'.$item->gambar_event) }}"
                                 class="img-thumbnail mt-2"
                                 style="max-height:120px;">
                        @endif
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai"
                                   value="{{ $item->tanggal_mulai }}"
                                   class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai"
                                   value="{{ $item->tanggal_selesai }}"
                                   class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Jenis Kejuaraan</label>
                        <select class="form-select editKejuaraan"
                                id="editKejuaraan{{ $item->id }}"
                                data-id="{{ $item->id }}"
                                required>
                            @foreach ($groupedJenis as $idKej => $rows)
                                <option value="{{ $idKej }}"
                                    {{ $idKej == $item->jenis->rekam_jejak_kejuaraan_id ? 'selected' : '' }}>
                                    {{ $rows->first()->kejuaraan->nama_kejuaraan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Kategori Kejuaraan (Jenis Rekam Jejak)</label>
                        <select name="rekam_jejak_jenis_id"
                                id="editJenis{{ $item->id }}"
                                class="form-select editJenis"
                                data-selected="{{ $item->rekam_jejak_jenis_id }}"
                                required>
                            <option value="">-- Pilih Kategori --</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-times"></i> Batal
                    </button>

                    <button type="submit" class="btn btn-warning">
                        <i class="fa fa-save"></i> Update
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endforeach


<script>
    const jenisData = @json($jenisRekam);
    document.getElementById("createKejuaraan").addEventListener("change", function () {
        const idKej = this.value;
        const jenisSelect = document.getElementById("createJenis");

        jenisSelect.innerHTML = `<option value="">-- Pilih Kategori --</option>`;

        const filtered = jenisData.filter(j => j.rekam_jejak_kejuaraan_id == idKej);

        filtered.forEach(j => {
            jenisSelect.innerHTML += `<option value="${j.id}">${j.nama_jenis}</option>`;
        });
    });

    document.querySelectorAll(".editKejuaraan").forEach(select => {

        select.addEventListener("change", function () {
            const eventId = this.dataset.id;
            const kejuaraanId = this.value;
            const jenisSelect = document.getElementById(`editJenis${eventId}`);

            jenisSelect.innerHTML = `<option value="">-- Pilih Kategori --</option>`;

            const filtered = jenisData.filter(j => j.rekam_jejak_kejuaraan_id == kejuaraanId);

            filtered.forEach(j => {
                jenisSelect.innerHTML += `
                    <option value="${j.id}">${j.nama_jenis}</option>
                `;
            });

            const selectedJenis = jenisSelect.dataset.selected;
            if (selectedJenis) {
                jenisSelect.value = selectedJenis;
            }
        });

        select.dispatchEvent(new Event("change"));
    });
</script>
