{{-- resources/views/admin/atlet/partials/form_cabor.blade.php --}}

@php
    $selectedCabor = old('cabor_id', $selectedCabor ?? ($atlet->cabor_id ?? null));
    $selectedNomor = old('cabor_nomor_id', $atlet->cabor_nomor_id ?? null);
    $selectedSpes  = old('cabor_spesialis_id', $atlet->cabor_spesialis_id ?? null);
    $selectedKategori = old('kategori_atlet_id', $atlet->kategori_atlet_id ?? null);

    $isFromCabor = isset($selectedCabor) && request()->has('cabor_id');
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">Cabang Olahraga & Kategori</div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Cabang Olahraga <span class="text-danger">*</span></label>

                <select name="cabor_id"
                        id="caborSelect"
                        class="form-control"
                        required
                        {{ $isFromCabor ? 'disabled readonly' : '' }}>

                    @if(!$isFromCabor)
                        <option value="">-- Pilih Cabor --</option>
                        @foreach($cabors as $c)
                            <option value="{{ $c->id }}" {{ (string)$selectedCabor === (string)$c->id ? 'selected' : '' }}>
                                {{ $c->nama_cabor }}
                            </option>
                        @endforeach
                    @else
                        @php $cabor = $cabors->firstWhere('id', $selectedCabor); @endphp
                        <option value="{{ $cabor->id }}" selected>{{ $cabor->nama_cabor }}</option>
                    @endif
                </select>

                @if($isFromCabor)
                    <input type="hidden" name="cabor_id" value="{{ $selectedCabor }}">
                @endif
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Nomor Cabor <span class="text-danger">*</span></label>

                <select name="cabor_nomor_id"
                        id="nomorSelect"
                        class="form-control"
                        required
                        {{ !$selectedCabor ? 'disabled' : '' }}>

                    <option value="">{{ $selectedCabor ? '-- Pilih Nomor --' : '-- Pilih Cabor Terlebih Dahulu --' }}</option>

                    @if($selectedCabor)
                        @php
                            $found = $cabors->firstWhere('id', $selectedCabor);
                            $nomors = $found?->nomors ?? collect();
                        @endphp

                        @foreach($nomors as $nm)
                            <option value="{{ $nm->id }}" {{ (string)$selectedNomor === (string)$nm->id ? 'selected' : '' }}>
                                {{ $nm->no_cabor }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Spesialis <span class="text-danger">*</span></label>

                <select name="cabor_spesialis_id"
                        id="spesialisSelect"
                        class="form-control"
                        required
                        {{ !$selectedNomor ? 'disabled' : '' }}>

                    <option value="">{{ $selectedNomor ? '-- Pilih Spesialis --' : '-- Pilih Nomor Terlebih Dahulu --' }}</option>

                    @if($selectedNomor)
                        @php
                            $spesList = collect();
                            foreach($cabors as $c) {
                                $nm = $c->nomors->firstWhere('id', $selectedNomor);
                                if ($nm) { $spesList = $nm->spesialis; break; }
                            }
                        @endphp

                        @foreach($spesList as $sp)
                            <option value="{{ $sp->id }}" {{ (string)$selectedSpes === (string)$sp->id ? 'selected' : '' }}>
                                {{ $sp->spesialis }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Kategori Atlet <span class="text-danger">*</span></label>

                <select name="kategori_atlet_id"
                        class="form-control"
                        required>
                    <option value="">-- Pilih Kategori --</option>

                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" {{ (string)$selectedKategori === (string)$kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>
    </div>
</div>
