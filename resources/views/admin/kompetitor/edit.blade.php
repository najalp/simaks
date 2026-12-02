{{-- resources/views/admin/kompetitor/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Data Kompetitor')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Edit Data Kompetitor</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.kompetitor.index') }}">Data Kompetitor</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Edit Data</a></li>
        </ul>
    </div>

    @include('admin.kompetitor._edit_header')

    @include('admin.kompetitor._sub_menu')

    <div class="row">
        <div class="col-md-12">
            
            <div id="section-identity" class="content-section d-none">
                <form action="{{ route('admin.kompetitor.update', $kompetitor->id) }}" method="POST" enctype="multipart/form-data" id="form-edit">
                    @csrf
                    @method('PUT')

                    @include('admin.kompetitor._edit_identity')

                    @if(!isset($readonly) || !$readonly)
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 8px;">
                        <div class="card-body text-end">
                            <a href="{{ route('admin.kompetitor.index') }}" class="btn btn-secondary me-2">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-warning px-5 shadow fw-bold text-dark">
                                <i class="fas fa-save me-2"></i>Update Profil
                            </button>
                        </div>
                    </div>
                    @endif
                </form>
            </div>

            <div id="section-documents" class="content-section d-none">
                @include('admin.kompetitor._edit_documents')
            </div>

            <div id="section-prestasi" class="content-section d-none">
                @include('admin.kompetitor._edit_prestasi')
            </div>

            <div id="section-fisik" class="content-section d-none">
                @include('admin.kompetitor._edit_fisik')
            </div>

            <div id="section-kecabangan" class="content-section d-none">
                @include('admin.kompetitor._edit_fisik_cabor')
            </div>

            <div id="section-keterampilan" class="content-section d-none">
                @include('admin.kompetitor._edit_keterampilan')
            </div>

            <div id="section-kesehatan" class="content-section d-none">
                @include('admin.kompetitor._edit_kesehatan')
            </div>

            <div id="section-psikologi" class="content-section d-none">
                @include('admin.kompetitor._edit_psikologi')
            </div>

            <div id="section-grafik" class="content-section">
                @include('admin.kompetitor._edit_grafik')
            </div>

        </div>
    </div>
</div>

@include('admin.kompetitor._create_scripts')

<script>
    function switchSection(sectionName) {
        document.querySelectorAll('.content-section').forEach(el => {
            el.classList.add('d-none');
        });

        document.getElementById('section-' + sectionName).classList.remove('d-none');

        document.querySelectorAll('#kompetitor-tab-menu .nav-link').forEach(el => {
            el.classList.remove('active');
        });

        document.getElementById('menu-' + sectionName).classList.add('active');
    }

    document.addEventListener('DOMContentLoaded', function() {
        @if(session('tab') == 'documents')
            switchSection('documents');
        @elseif(session('tab') == 'prestasi')
            switchSection('prestasi');
        @elseif(session('tab') == 'fisikumum')
            switchSection('fisik');
        @elseif(session('tab') == 'kecabangan') 
            switchSection('kecabangan');
        @elseif(session('tab') == 'keterampilan') 
            switchSection('keterampilan');
        @elseif(session('tab') == 'kesehatan') 
            switchSection('kesehatan');
        @elseif(session('tab') == 'psikologi') 
            switchSection('psikologi');
        @elseif(session('tab') == 'identity')
            switchSection('identity');
        @else
            switchSection('grafik');
            
            const oldCaborId = "{{ old('cabor_id', $kompetitor->cabors->first()->id ?? '') }}";
            const oldNomorId = "{{ old('cabor_nomor_id', $kompetitor->nomors->first()->id ?? '') }}";
            
            if(oldCaborId) {
                filterNomor(oldNomorId);
            }
        @endif
    });

    function filterNomor(selectedNomorId = null) {
        const caborId = document.getElementById('caborSelect').value;
        const nomorSelect = document.getElementById('nomorSelect');
        const spesialisSelect = document.getElementById('spesialisSelect');

        nomorSelect.innerHTML = '<option value="">-- Pilih Nomor --</option>';
        if(!selectedNomorId) {
             spesialisSelect.innerHTML = '<option value="">-- Pilih Spesialisasi --</option>';
             spesialisSelect.disabled = true;
        }

        if (caborId) {
            const selectedData = dataCabor.find(item => item.id == caborId);
            if (selectedData && selectedData.nomors.length > 0) {
                nomorSelect.disabled = false;
                selectedData.nomors.forEach(nomor => {
                    let option = document.createElement('option');
                    option.value = nomor.id;
                    option.text = nomor.no_cabor;
                    if (selectedNomorId && nomor.id == selectedNomorId) { option.selected = true; }
                    nomorSelect.appendChild(option);
                });
                if(selectedNomorId) {
                    const oldSpesialisId = "{{ isset($kompetitor) ? old('cabor_spesialis_id', $kompetitor->spesialisasis->first()->id ?? '') : '' }}";
                    filterSpesialis(oldSpesialisId);
                }
            } else {
                let option = document.createElement('option');
                option.text = "Tidak ada nomor tanding";
                nomorSelect.appendChild(option);
            }
        }
    }

    function filterSpesialis(selectedSpesialisId = null) {
        const caborId = document.getElementById('caborSelect').value;
        const nomorId = document.getElementById('nomorSelect').value;
        const spesialisSelect = document.getElementById('spesialisSelect');

        spesialisSelect.innerHTML = '<option value="">-- Pilih Spesialisasi --</option>';
        
        if (caborId && nomorId) {
            spesialisSelect.disabled = false;
            const selectedCabor = dataCabor.find(item => item.id == caborId);
            const selectedNomor = selectedCabor.nomors.find(item => item.id == nomorId);

            if (selectedNomor && selectedNomor.spesialis.length > 0) {
                selectedNomor.spesialis.forEach(spes => {
                    let option = document.createElement('option');
                    option.value = spes.id;
                    option.text = spes.spesialis;
                    if (selectedSpesialisId && spes.id == selectedSpesialisId) { option.selected = true; }
                    spesialisSelect.appendChild(option);
                });
            } else {
                let option = document.createElement('option');
                option.text = "Tidak ada spesialisasi";
                spesialisSelect.appendChild(option);
            }
        }
    }
</script>
@endsection