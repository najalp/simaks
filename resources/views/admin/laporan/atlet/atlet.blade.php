{{-- resources/views/admin/laporan/atlet/atlet.blade.php --}}
@extends('layouts.admin')
@section('title', 'Laporan Data Atlet')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0 fw-bold">Laporan Data Atlet</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>Modul Laporan</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>Atlet Terdaftar</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-12 col-md-4 mb-4">
            <div class="card card-secondary h-100">
                <div class="card-body skew-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalAtlet ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Total Atlet Keseluruhan</h5>
                    </div>
                    <div class="pull-right mt-3 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-users"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 mb-4">
            <div class="card card-success bg-success-gradient h-100">
                <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalPutra ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Atlet Putra</h5>
                    </div>
                    <div class="pull-right mt-3 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-male"></i></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 mb-4">
            <div class="card card-danger bg-danger-gradient h-100">
                <div class="card-body curves-shadow d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $totalPutri ?? 0 }}</h1>
                        <h5 class="op-8 mb-0">Atlet Putri</h5>
                    </div>
                    <div class="pull-right mt-3 text-end">
                        <h3 class="fw-bold op-8 mb-0"><i class="fas fa-female"></i></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.laporan.atlet._menu')

    <div class="laporan-section">
        
        @if($tab == 'profil')
            @include('admin.laporan.atlet._tabel')

        @elseif($tab == 'documents')
            @include('admin.laporan.atlet._dokumen')

        @elseif($tab == 'prestasi')
            @include('admin.laporan.atlet._prestasi')

        @elseif($tab == 'fisik')
            @include('admin.laporan.atlet._fisik')

        @elseif($tab == 'fisik_cabor')
            @include('admin.laporan.atlet._fisik_cabor')

        @elseif($tab == 'keterampilan')
            @include('admin.laporan.atlet._keterampilan')

        @elseif($tab == 'kesehatan')
            @include('admin.laporan.atlet._kesehatan')

        @elseif($tab == 'psikologi')
            @include('admin.laporan.atlet._psikologi')
            
        @endif

    </div>

</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#filter_prov').change(function() {
            let provID = $(this).val();
            $('#filter_kab').empty().append('<option value="">Semua Kab/Kota</option>').prop('disabled', !provID);
            $('#filter_kec').empty().append('<option value="">Semua Kecamatan</option>').prop('disabled', true);
            $('#filter_desa').empty().append('<option value="">Semua Desa</option>').prop('disabled', true);

            if(provID) {
                $.ajax({
                    url: "{{ route('admin.wilayah.kabupaten', ':id') }}".replace(':id', provID),
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $.each(data, function(key, value) {
                            $('#filter_kab').append('<option value="'+ value.kode +'">'+ value.nama +'</option>');
                        });
                    }
                });
            }
        });

        $('#filter_kab').change(function() {
            let kabID = $(this).val();
            $('#filter_kec').empty().append('<option value="">Semua Kecamatan</option>').prop('disabled', !kabID);
            $('#filter_desa').empty().append('<option value="">Semua Desa</option>').prop('disabled', true);

            if(kabID) {
                $.ajax({
                    url: "{{ route('admin.wilayah.kecamatan', ':id') }}".replace(':id', kabID),
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $.each(data, function(key, value) {
                            $('#filter_kec').append('<option value="'+ value.kode +'">'+ value.nama +'</option>');
                        });
                    }
                });
            }
        });

        $('#filter_kec').change(function() {
            let kecID = $(this).val();
            $('#filter_desa').empty().append('<option value="">Semua Desa</option>').prop('disabled', !kecID);

            if(kecID) {
                $.ajax({
                    url: "{{ route('admin.wilayah.desa', ':id') }}".replace(':id', kecID),
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $.each(data, function(key, value) {
                            $('#filter_desa').append('<option value="'+ value.kode +'">'+ value.nama +'</option>');
                        });
                    }
                });
            }
        });
    });
</script>
@endpush

@endsection