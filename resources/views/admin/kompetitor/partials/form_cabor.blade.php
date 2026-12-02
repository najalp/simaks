{{-- resources/views/admin/kompetitor/partials/form_cabor.blade.php --}}
@php
    // prioritas nilai:
    // old() > data edit > selectedCabor (dari halaman cabor) > null
    $selectedCabor = old('cabor_id', $selectedCabor ?? ($kompetitor->cabor_id ?? null));
    $selectedNomor  = old('cabor_nomor_id', $kompetitor->cabor_nomor_id ?? null);
    $selectedSpes   = old('cabor_spesialis_id', $kompetitor->cabor_spesialis_id ?? null);

    $isFromCabor = isset($selectedCabor) && $selectedCabor !== null && request()->has('cabor_id');
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">Cabang Olahraga</div>
    <div class="card-body">

        <div class="row">

            {{-- CABOR --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Cabang Olahraga</label>

                <select name="cabor_id"
                        id="caborSelect"
                        class="form-control"
                        required
                        {{ $isFromCabor ? 'readonly disabled' : '' }}>

                    @if(!$isFromCabor)
                        <option value="">-- Pilih Cabor --</option>
                        @foreach($cabors as $c)
                            <option value="{{ $c->id }}"
                                {{ (string)$selectedCabor === (string)$c->id ? 'selected' : '' }}>
                                {{ $c->nama_cabor }}
                            </option>
                        @endforeach
                    @else
                        @php
                            $cabor = $cabors->firstWhere('id', $selectedCabor);
                        @endphp
                        <option value="{{ $cabor->id }}" selected>
                            {{ $cabor->nama_cabor }}
                        </option>
                    @endif
                </select>

                @if($isFromCabor)
                    <input type="hidden" name="cabor_id" value="{{ $selectedCabor }}">
                @endif
            </div>

            {{-- NOMOR --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Nomor Cabor</label>

                <select name="cabor_nomor_id"
                        id="nomorSelect"
                        class="form-control"
                        required
                        {{ !$selectedCabor ? 'disabled' : '' }}>

                    <option value="">
                        {{ $selectedCabor ? '-- Pilih Nomor --' : '-- Pilih Cabor Terlebih Dahulu --' }}
                    </option>

                    @if($selectedCabor)
                        @php
                            $found = $cabors->firstWhere('id', $selectedCabor);
                            $nomorOptions = $found?->nomors ?? collect();
                        @endphp

                        @foreach($nomorOptions as $nm)
                            <option value="{{ $nm->id }}"
                                {{ (string)$selectedNomor === (string)$nm->id ? 'selected' : '' }}>
                                {{ $nm->no_cabor }}
                            </option>
                        @endforeach
                    @endif

                </select>
            </div>

            {{-- SPESIALIS --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Nomor Spesialis</label>

                <select name="cabor_spesialis_id"
                        id="spesialisSelect"
                        class="form-control"
                        required
                        {{ !$selectedNomor ? 'disabled' : '' }}>

                    <option value="">
                        {{ $selectedNomor ? '-- Pilih Spesialis --' : '-- Pilih Nomor Terlebih Dahulu --' }}
                    </option>

                    @if($selectedNomor)
                        @php
                            $spOptions = collect();
                            foreach($cabors as $c) {
                                $nm = $c->nomors->firstWhere('id', $selectedNomor);
                                if ($nm) { $spOptions = $nm->spesialis; break; }
                            }
                        @endphp

                        @foreach($spOptions as $sp)
                            <option value="{{ $sp->id }}"
                                {{ (string)$selectedSpes === (string)$sp->id ? 'selected' : '' }}>
                                {{ $sp->spesialis }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
(function(){
    const cabors = @json($cabors);

    const caborSelect = document.getElementById('caborSelect');
    const nomorSelect = document.getElementById('nomorSelect');
    const spesialisSelect = document.getElementById('spesialisSelect');

    function empty(select, placeholder) {
        select.innerHTML = `<option value="">${placeholder}</option>`;
    }

    function populateNomor(caborId, preselect = null) {
        empty(nomorSelect, '-- Pilih Nomor --');
        nomorSelect.disabled = false;

        const c = cabors.find(x => String(x.id) === String(caborId));
        if (!c || !c.nomors.length) {
            empty(nomorSelect, '-- Tidak ada nomor --');
            nomorSelect.disabled = true;
            empty(spesialisSelect, '-- Pilih Nomor Terlebih Dahulu --');
            spesialisSelect.disabled = true;
            return;
        }

        c.nomors.forEach(n => {
            nomorSelect.innerHTML += `<option value="${n.id}" ${preselect && preselect == n.id ? 'selected':''}>${n.no_cabor}</option>`;
        });

        if (preselect) populateSpesialis(preselect, '{{ $selectedSpes ?? "" }}');
    }

    function populateSpesialis(nomorId, preselect = null) {
        empty(spesialisSelect, '-- Pilih Spesialis --');
        spesialisSelect.disabled = false;

        let nomor = null;
        for (const c of cabors) {
            nomor = c.nomors.find(n => String(n.id) === String(nomorId));
            if (nomor) break;
        }
        if (!nomor || !nomor.spesialis.length) {
            empty(spesialisSelect, '-- Tidak ada spesialis --');
            spesialisSelect.disabled = true;
            return;
        }

        nomor.spesialis.forEach(s => {
            spesialisSelect.innerHTML += `<option value="${s.id}" ${preselect && preselect == s.id ? 'selected':''}>${s.spesialis}</option>`;
        });
    }

    caborSelect?.addEventListener('change', function(){
        const cid = this.value;
        if (!cid) {
            empty(nomorSelect, '-- Pilih Cabor Terlebih Dahulu --');
            nomorSelect.disabled = true;
            empty(spesialisSelect, '-- Pilih Nomor Terlebih Dahulu --');
            spesialisSelect.disabled = true;
            return;
        }
        populateNomor(cid);
    });

    nomorSelect?.addEventListener('change', function(){
        const nid = this.value;
        if (!nid) {
            empty(spesialisSelect, '-- Pilih Nomor Terlebih Dahulu --');
            spesialisSelect.disabled = true;
            return;
        }
        populateSpesialis(nid);
    });

    const initialCabor = '{{ $selectedCabor }}';
    const initialNomor = '{{ $selectedNomor }}';

    if (initialCabor) {
        populateNomor(initialCabor, initialNomor);
    }
})();
</script>
@endpush
