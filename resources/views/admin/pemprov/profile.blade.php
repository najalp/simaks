{{-- resources/views/admin/pemprov/profile.blade.php --}}
@extends('layouts.admin')
@section('title', 'Profil Pemprov')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap pt-2 pb-3">
    <div>
        <h3 class="fw-bold mb-1">PROFILE DISPORA</h3>
        <h6 class="text-muted">DINAS PEMUDA OLAHRAGA KEBUDAYAAN DAN PARIWISATA.</h6>
    </div>
    <a href="{{ route('admin.pemprov.profile.edit') }}" class="btn btn-warning">
        <i class="fa fa-edit me-1"></i> Edit Profil
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="fa fa-building me-2"></i> Identitas Pemerintahan Provinsi</h4>
    </div>

    <div class="card-body">

        <div class="row">
            <div class="col-md-3 text-center border-end">
                @if ($pemprov->logo)
                    <img src="{{ asset('storage/' . $pemprov->logo) }}" 
                         class="img-fluid rounded shadow-sm mb-3"
                         style="max-height: 140px;" alt="Logo Pemprov">
                @else
                    <img src="{{ asset('admin/assets/img/iconuser.png') }}"
                         class="img-fluid rounded shadow-sm mb-3"
                         style="max-height: 140px;">
                @endif

                <h5 class="fw-bold mb-0">{{ $pemprov->nama }}</h5>
                <small class="text-muted d-block">{{ $pemprov->email }}</small>
            </div>

            <div class="col-md-9">
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <th style="width: 25%">Provinsi</th>
                            <td>:</td>
                            <td>{{ $pemprov->nama_provinsi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Kabupaten / Kota</th>
                            <td>:</td>
                            <td>{{ $pemprov->nama_kabupaten ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td>:</td>
                            <td>{{ $pemprov->nama_kecamatan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Desa / Kelurahan</th>
                            <td>:</td>
                            <td>{{ $pemprov->nama_desa ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Alamat Kantor</th>
                            <td>:</td>
                            <td>{{ $pemprov->alamat_detail ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Diperbarui</th>
                            <td>:</td>
                            <td>{{ $pemprov->updated_at?->format('d M Y, H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
