{{-- resources/views/admin/event/cabor/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Kelola Cabor & Nomor Event')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Kelola Cabor & Nomor</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.event.index') }}">Event</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.event.show', $event->id) }}">{{ $event->nama_event }}</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>Kelola Cabor</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-profile card-secondary border-0 shadow-sm" style="border-radius: 8px;">
                <div class="card-header position-relative" style="background-image: url('{{ asset('admin/assets/img/blogpost.jpg') }}'); background-size: cover; background-position: center; height: 180px; border-radius: 8px 8px 0 0;">
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3); border-radius: 8px 8px 0 0;"></div>
                    
                    <div class="position-absolute" style="bottom: -50px; left: 40px; z-index: 10;">
                        <div style="width: 130px; height: 130px;">
                            <img src="{{ $event->gambar_event ? asset('storage/'.$event->gambar_event) : 'https://placehold.co/400x400/EFEFEF/AAAAAA?text=Poster' }}" 
                                 class="rounded-3 border-4 border-white shadow bg-white" 
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    </div>
                </div>

                <div class="card-body bg-white pt-0 px-4 pb-3" style="border-radius: 0 0 8px 8px;">
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between" style="margin-top: 15px; margin-left: 190px;">
                        
                        <div class="mb-3 mb-md-0">
                            <h4 class="fw-bold mb-1 text-dark">{{ $event->nama_event }}</h4>
                            <div class="text-muted small">
                                <i class="fas fa-calendar-alt me-1 text-warning"></i> 
                                {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($event->tanggal_selesai)->format('d M Y') }}
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-warning btn-sm fw-bold text-dark shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahCabor">
                                <i class="fas fa-plus-circle me-1"></i> Tambah / Input Data
                            </button>
                            <a href="{{ route('admin.event.show', $event->id) }}" class="btn btn-secondary btn-sm text-white fw-bold shadow-sm px-3">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @include('admin.event.cabor._table_list')
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahCabor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i> Tambah Cabor & Nomor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @include('admin.event.cabor._form_create')
            </div>
        </div>
    </div>
</div>

@include('admin.event.cabor._modal_edit')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    .bg-primary-gradient { background: linear-gradient(-45deg, #1572e8, #48abf7); }
    .select2-container--bootstrap-5 .select2-selection { border-radius: 6px; }
    .select2-container { z-index: 9999; } 
</style>

<script>
    $(document).ready(function() {
        $('#modalTambahCabor').on('shown.bs.modal', function () {
            $('#caborSelect, #nomorSelect').select2({ theme: "bootstrap-5", width: '100%', dropdownParent: $('#modalTambahCabor') });
        });
    });

    function filterNomor() {
        let caborId = document.getElementById('caborSelect').value;
        let selectNomor = document.getElementById('nomorSelect');
        let spesialisContainer = document.getElementById('spesialisContainer');

        $(selectNomor).empty().append('<option value="">-- Pilih Nomor --</option>').trigger('change');
        if(spesialisContainer) spesialisContainer.innerHTML = '<div class="text-center text-muted py-3 small fst-italic">Silakan pilih Nomor Tanding terlebih dahulu.</div>';
        
        if(caborId) {
            $.get("{{ url('admin/ajax/kompetitor/nomor') }}/" + caborId, function(data) {
                $(selectNomor).empty().append('<option value="">-- Pilih Nomor --</option>');
                $.each(data, function(index, value) {
                    let genderLabel = (value.gender && value.gender !== 'null') ? ' (' + value.gender.charAt(0).toUpperCase() + value.gender.slice(1) + ')' : '';
                    $(selectNomor).append('<option value="'+ value.id +'">'+ value.no_cabor + genderLabel +'</option>');
                });
            });
        }
    }

    function filterSpesialis() {
        let nomorId = document.getElementById('nomorSelect').value;
        let spesialisContainer = document.getElementById('spesialisContainer');

        if(nomorId) {
            spesialisContainer.innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary" role="status"></div> Loading...</div>';
            $.get("{{ url('admin/ajax/kompetitor/spesialis') }}/" + nomorId, function(data) {
                spesialisContainer.innerHTML = ''; 
                if(data.length === 0) {
                    spesialisContainer.innerHTML = '<div class="text-center text-muted small py-2">Tidak ada spesialisasi tersedia.</div>';
                } else {
                    $.each(data, function(index, value) {
                        let checkboxHtml = `
                            <div class="form-check mb-1 ps-0"><div class="custom-control custom-checkbox ps-0">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="cabor_spesialis_id[]" value="${value.id}" id="spesialis_${value.id}">
                                <label class="form-check-label small align-middle" for="spesialis_${value.id}">${value.spesialis}</label>
                            </div></div>`;
                        spesialisContainer.insertAdjacentHTML('beforeend', checkboxHtml);
                    });
                }
            });
        }
    }

    function editCaborNomor(id, caborId, nomorId, selectedSpesialisIds) {
        console.log("Edit Triggered:", {id, caborId, nomorId, selectedSpesialisIds});

        if (!nomorId) {
            alert("Error: ID Nomor Tanding tidak ditemukan. Silakan refresh halaman.");
            return;
        }

        let form = document.getElementById('formEditCabor');
        form.action = "{{ url('admin/event/cabor') }}/" + id;

        document.getElementById('editCaborSelect').value = caborId;
        document.getElementById('editCaborIdHidden').value = caborId;
        document.getElementById('editNomorIdHidden').value = nomorId;

        let selectEditNomor = document.getElementById('editNomorSelect');
        $(selectEditNomor).empty().append('<option>Loading...</option>');
        
        $.get("{{ url('admin/ajax/kompetitor/nomor') }}/" + caborId)
            .done(function(data) {
                $(selectEditNomor).empty();
                let found = false;
                
                $.each(data, function(index, value) {
                    let isSelected = (String(value.id) === String(nomorId));
                    if(isSelected) found = true;

                    let genderLabel = (value.gender && value.gender !== 'null') ? ' (' + value.gender.charAt(0).toUpperCase() + value.gender.slice(1) + ')' : '';
                    
                    $(selectEditNomor).append(
                        $('<option>', {
                            value: value.id,
                            text: value.no_cabor + genderLabel,
                            selected: isSelected
                        })
                    );
                });

                if(!found) {
                    $(selectEditNomor).append('<option selected disabled class="text-danger">Data Nomor (ID: '+nomorId+') Tidak Ditemukan di Master</option>');
                }
            })
            .fail(function() {
                $(selectEditNomor).empty().append('<option selected disabled>Gagal memuat data nomor</option>');
            });

        let editSpesialisContainer = document.getElementById('editSpesialisContainer');
        editSpesialisContainer.innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-warning" role="status"></div> Memuat data...</div>';

        $.get("{{ url('admin/ajax/kompetitor/spesialis') }}/" + nomorId)
            .done(function(data) {
                editSpesialisContainer.innerHTML = ''; 
                
                if(data.length === 0) {
                    editSpesialisContainer.innerHTML = '<div class="text-center text-muted small py-2">Tidak ada spesialisasi tersedia untuk nomor ini.</div>';
                } else {
                    $.each(data, function(index, value) {
                        let isChecked = selectedSpesialisIds.map(String).includes(String(value.id)) ? 'checked' : '';
                        
                        let checkboxHtml = `
                            <div class="form-check mb-1 ps-0">
                                <div class="custom-control custom-checkbox ps-0 bg-white border rounded p-2 d-flex align-items-center">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" name="cabor_spesialis_id[]" value="${value.id}" id="edit_spesialis_${value.id}" ${isChecked}>
                                    <label class="form-check-label small align-middle fw-bold cursor-pointer flex-grow-1" for="edit_spesialis_${value.id}">
                                        ${value.spesialis}
                                    </label>
                                </div>
                            </div>
                        `;
                        editSpesialisContainer.insertAdjacentHTML('beforeend', checkboxHtml);
                    });
                }
            })
            .fail(function(jqXHR, textStatus, errorThrown) {
                console.error("AJAX Error:", textStatus, errorThrown);
                editSpesialisContainer.innerHTML = '<div class="text-center text-danger small py-2"><i class="fas fa-exclamation-circle"></i> Gagal memuat data spesialis. (Cek Console)</div>';
            });

        var myModal = new bootstrap.Modal(document.getElementById('modalEditCabor'));
        myModal.show();
    }
</script>
@endsection