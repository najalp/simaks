{{-- resources/views/admin/wasit/partials/form_peran.blade.php --}}

@php
    $get = fn($k) => old($k, isset($wasit) ? $wasit->$k : null);
    $selectedCabors = old('cabor_id', isset($wasit) ? $wasit->cabors->pluck('id')->toArray() : []);
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">
        <i class="fa fa-clipboard-check me-2"></i> Data Peran & Kepengwasitan
    </div>

    <div class="card-body">

        <div class="row">

            {{-- MULTI CABOR (CHECKBOX) --}}
            <div class="col-12 mb-3">
                <label class="form-label fw-semibold">Cabang Olahraga yang Diikuti</label>

                <div class="row">
                    @foreach($cabors as $c)
                        <div class="col-md-4 col-sm-6 mb-2">
                            <div class="form-check border rounded p-2">
                                <input type="checkbox"
                                       name="cabor_id[]"
                                       value="{{ $c->id }}"
                                       class="form-check-input"
                                       id="cabor_{{ $c->id }}"
                                       {{ in_array($c->id, $selectedCabors) ? 'checked' : '' }}>
                                <label for="cabor_{{ $c->id }}" class="form-check-label">
                                    {{ $c->nama_cabor }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                @error('cabor_id')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
