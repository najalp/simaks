{{-- resources/views/admin/event/_show_tab_peserta.blade.php --}}
<div class="tab-pane fade" id="peserta" role="tabpanel">
    
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom py-3">
             <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-gradient p-2 rounded me-3 shadow-sm text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fa fa-filter fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-primary mb-0">Filter Data Peserta</h5>
                        <p class="text-muted small mb-0">
                            Pilih urutan: <strong>Cabor &#10141; Nomor &#10141; Spesialisasi</strong> untuk melihat dan menambah peserta.
                        </p>
                    </div>
                </div>
                
                <button type="button" class="btn btn-sm btn-outline-danger shadow-sm" onclick="window.location.reload();">
                    <i class="fas fa-sync-alt me-1"></i> Reset Filter
                </button>
            </div>
        </div>

        <div class="card-body bg-light rounded-bottom position-relative">
            
            <div id="filter-loader" class="position-absolute top-0 end-0 m-3 text-primary d-none" style="z-index: 5;">
                <div class="spinner-border spinner-border-sm" role="status"></div> 
                <span class="small fw-bold ms-1">Memuat Data...</span>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1">
                        <i class="fas fa-medal me-1 text-secondary"></i> Cabang Olahraga
                    </label>
                    <select id="filter-cabor" class="form-select form-select-sm shadow-sm border-secondary-subtle">
                        <option value="">-- Pilih Cabor --</option>
                        @foreach($eventCabors->unique('cabor_id') as $ec)
                            <option value="{{ $ec->cabor_id }}" {{ $selectedCabor == $ec->cabor_id ? 'selected' : '' }}>
                                {{ $ec->cabor->nama_cabor }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1">
                        <i class="fa fa-flag me-1 text-secondary"></i> Nomor Tanding
                    </label>
                    <select id="filter-nomor" class="form-select form-select-sm shadow-sm border-secondary-subtle" {{ !$selectedCabor ? 'disabled' : '' }}>
                        <option value="">-- Pilih Nomor --</option>
                        @if($selectedCabor)
                            @php $currentCabor = $eventCabors->where('cabor_id', $selectedCabor)->first(); @endphp
                            @if($currentCabor)
                                @foreach($currentCabor->nomors as $nm)
                                    <option value="{{ $nm->id }}" {{ $selectedNomor == $nm->id ? 'selected' : '' }}>
                                        {{ $nm->nomor->no_cabor }} {{ !empty($nm->nomor->gender) ? '('.ucfirst($nm->nomor->gender).')' : '' }}
                                    </option>
                                @endforeach
                            @endif
                        @endif
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold text-dark small mb-1">
                        <i class="fas fa-list-ol me-1 text-secondary"></i> Spesialisasi / Kelas
                    </label>
                    <select id="filter-spesialis" class="form-select form-select-sm shadow-sm border-secondary-subtle" {{ !$selectedNomor ? 'disabled' : '' }}>
                        <option value="">-- Pilih Spesialis --</option>
                        @if($selectedNomor)
                            @foreach($tabs as $tab)
                                <option value="{{ $tab->id }}" {{ $selectedSpesialis == $tab->id ? 'selected' : '' }}>
                                    {{ $tab->spesialis->spesialis }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div id="peserta-content-area" class="position-relative">
        <div id="content-overlay" class="position-absolute w-100 h-100 bg-white bg-opacity-75 d-none justify-content-center align-items-start pt-5" style="z-index: 10; top:0; left:0;">
             <div class="spinner-border text-primary" role="status"></div>
        </div>

        @include('admin.event._show_tab_peserta_content') 
    </div>

</div>