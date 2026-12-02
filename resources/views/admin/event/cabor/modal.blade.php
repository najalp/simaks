{{-- resources/views/admin/event/cabor/modal.blade.php --}}

<div class="modal fade" id="modalCaborTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">

        <form action="{{ route('admin.event.cabor.store') }}" method="POST">
            @csrf
            <input type="hidden" name="event_id" value="{{ $event->id }}">

            <div class="modal-content">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Tambah Cabor Event</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="form-group mb-3">
                        <label class="fw-bold">Nama Cabor</label>
                        <select id="addCabor" class="form-select" name="cabor_id" required>
                            <option value="">-- Pilih --</option>
                            @foreach ($cabors as $c)
                                <option value="{{ $c->id }}">{{ $c->nama_cabor }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">Nomor Cabor</label>
                        <select id="addNomor" class="form-select" name="cabor_nomor_id" required>
                            <option value="">-- Pilih Cabor Terlebih Dahulu --</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold d-block">Spesialis</label>
                        <div id="addSpesialisContainer" class="p-2 border rounded">
                            <span class="text-muted">Pilih nomor terlebih dahulu</span>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Simpan
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>


{{--  MODAL EDIT --}}

@foreach ($eventCabors as $item)

@php
    // nomor default berdasarkan relasi tabel event_cabor_nomor
    $defaultNomor = $item->nomors->first()->cabor_nomor_id ?? null;

    // ambil id spesialis yang benar dari relasi nested (cabor_spesialis.id)
    $defaultSpesialis = $item->nomors
        ->flatMap(fn($n) => $n->spesialis->map(fn($sp) => $sp->spesialis->id))
        ->unique()
        ->values()
        ->toArray();
@endphp


<div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">

        <form action="{{ route('admin.event.cabor.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-content">

                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold">
                        Edit Cabor Event — {{ $item->cabor->nama_cabor }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="form-group mb-3">
                        <label class="fw-bold">Cabang Olahraga</label>
                        <select class="form-select selectCaborEdit"
                                data-id="{{ $item->id }}"
                                name="cabor_id"
                                required>

                            @foreach ($cabors as $c)
                                <option value="{{ $c->id }}"
                                    {{ $item->cabor_id == $c->id ? 'selected' : '' }}>
                                    {{ $c->nama_cabor }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">Nomor Cabor</label>
                        <select class="form-select selectNomorEdit"
                                id="nomorEdit{{ $item->id }}"
                                data-default="{{ $defaultNomor }}"
                                name="cabor_nomor_id"
                                required>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold d-block">Spesialis</label>

                        <div id="spesialisEdit{{ $item->id }}"
                             data-selected='@json($defaultSpesialis)'
                             class="p-2 border rounded">
                            <span class="text-muted">Memuat spesialis…</span>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-warning">
                        <i class="fa fa-save me-1"></i> Update
                    </button>
                </div>

            </div>

        </form>
    </div>
</div>

@endforeach


<script>
    const allNomors = @json($nomors);
    const allSpesialis = @json($spesialis);

    document.getElementById('addCabor').addEventListener('change', function () {

        const caborID = this.value;
        const nomorSelect = document.getElementById('addNomor');
        const spesContainer = document.getElementById('addSpesialisContainer');

        nomorSelect.innerHTML = '<option value="">-- Pilih Nomor --</option>';
        spesContainer.innerHTML = '<span class="text-muted">Pilih nomor terlebih dahulu</span>';

        allNomors
            .filter(n => n.cabor_id == caborID)
            .forEach(n =>
                nomorSelect.innerHTML += `<option value="${n.id}">${n.no_cabor}</option>`
            );
    });

    document.getElementById('addNomor').addEventListener('change', function () {

        const nomorID = this.value;
        const container = document.getElementById('addSpesialisContainer');

        container.innerHTML = '';

        allSpesialis
            .filter(s => s.cabor_nomor_id == nomorID)
            .forEach(s =>
                container.innerHTML += `
                    <label class="d-block">
                        <input type="checkbox" name="cabor_spesialis_id[]" value="${s.id}">
                        ${s.spesialis}
                    </label>`
            );
    });

    document.querySelectorAll('.selectCaborEdit').forEach(select => {

        const itemID = select.dataset.id;
        const nomorSelect = document.getElementById('nomorEdit' + itemID);
        const savedNomor = nomorSelect.dataset.default;

        loadNomorEdit(itemID, select.value, savedNomor, true);

        select.addEventListener('change', function () {
            loadNomorEdit(itemID, this.value, null, false);
        });
    });


    function loadNomorEdit(itemID, caborID, savedNomorID = null, firstLoad = false) {

        const nomorSelect = document.getElementById('nomorEdit' + itemID);
        const spesContainer = document.getElementById('spesialisEdit' + itemID);

        nomorSelect.innerHTML = '<option value="">-- Pilih Nomor --</option>';
        spesContainer.innerHTML = '<span class="text-muted">Pilih nomor terlebih dahulu</span>';

        allNomors
            .filter(n => n.cabor_id == caborID)
            .forEach(n => {

                const selected = (savedNomorID == n.id) ? 'selected' : '';

                nomorSelect.innerHTML += `
                    <option value="${n.id}" ${selected}>${n.no_cabor}</option>
                `;
            });

        nomorSelect.onchange = function () {
            loadSpesialisEdit(itemID, this.value);
        };

        if (firstLoad && savedNomorID) {
            setTimeout(() => loadSpesialisEdit(itemID, savedNomorID), 150);
        }
    }


    function loadSpesialisEdit(itemID, nomorID) {

        const container = document.getElementById('spesialisEdit' + itemID);
        const selected = JSON.parse(container.dataset.selected || "[]");

        container.innerHTML = '';

        allSpesialis
            .filter(s => s.cabor_nomor_id == nomorID)
            .forEach(s => {

                const checked = selected.includes(s.id) ? 'checked' : '';

                container.innerHTML += `
                    <label class="d-block">
                        <input type="checkbox" name="cabor_spesialis_id[]" value="${s.id}" ${checked}>
                        ${s.spesialis}
                    </label>
                `;
            });

        if (container.innerHTML.trim() === '') {
            container.innerHTML = '<span class="text-muted">Tidak ada spesialis</span>';
        }
    }

</script>
