{{-- resources/views/admin/kompetitor/partials/form_pembinaan.blade.php --}}
@php 
    $get = fn($k) => old($k, isset($kompetitor) ? $kompetitor->$k : null); 
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">Informasi Pembinaan</div>

    <div class="card-body">
        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Asal Sentra / Pembinaan</label>
                <select name="asal_pembinaan" class="form-select" id="asalPembinaanSelect">
                    <option value="">-- Pilih --</option>

                    @php
                        $options = [
                            'CYATC',
                            'SLOMPN',
                            'SPOBNAS',
                            'SPOPDA/SKO',
                            'PPLP Daerah/KKO',
                            'Lainnya'
                        ];
                    @endphp

                    @foreach ($options as $opt)
                        <option value="{{ $opt }}"
                            {{ $get('asal_pembinaan') == $opt ? 'selected' : '' }}>
                            {{ $opt }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Pembinaan</label>
                <input type="text"
                       name="nama_pembinaan"
                       value="{{ $get('nama_pembinaan') }}"
                       class="form-control">
            </div>

        </div>
    </div>
</div>
