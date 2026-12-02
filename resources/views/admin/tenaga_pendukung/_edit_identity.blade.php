{{-- resources/views/admin/tenaga_pendukung/_edit_identity.blade.php --}}
@php
    $isReadonly = isset($readonly) && $readonly;

    $isKtpSama = false;
    if (
        $tenagaPendukung->provinsi_kode == $tenagaPendukung->ktp_provinsi_kode &&
        $tenagaPendukung->kabupaten_kode == $tenagaPendukung->ktp_kabupaten_kode &&
        $tenagaPendukung->kecamatan_kode == $tenagaPendukung->ktp_kecamatan_kode &&
        $tenagaPendukung->desa_kode == $tenagaPendukung->ktp_desa_kode &&
        $tenagaPendukung->alamat_detail == $tenagaPendukung->ktp_alamat_detail
    ) {
        $isKtpSama = true;
    }
    
    if(empty($tenagaPendukung->ktp_provinsi_kode)) {
        $isKtpSama = true;
    }

    $totalCabors = count($cabors);
    $terpilihCabor = count($selectedCabors ?? []);
    $isAllCabor = ($totalCabors > 0 && $terpilihCabor == $totalCabors) || old('is_all_cabor') == '1';
@endphp

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single {
        height: 38px;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    .disabled-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255, 255, 255, 0.7);
        z-index: 10;
        display: none;
    }
</style>

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-body">
        
        <div class="d-flex align-items-center mb-4">
            <div class="bg-primary-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user text-white fa-lg"></i>
            </div>
            <h5 class="card-title fw-bold text-primary mb-0">Identitas Diri & Kontak</h5>
        </div>

        <div class="row g-4">
            @include('admin.tenaga_pendukung._edit_identity_personal')
            @include('admin.tenaga_pendukung._edit_identity_alamat')
            @include('admin.tenaga_pendukung._edit_identity_profesi')
            @include('admin.tenaga_pendukung._edit_identity_pendidikan')
            @include('admin.tenaga_pendukung._edit_identity_akun')
        </div>
        
    </div>
</div>

@include('admin.tenaga_pendukung._edit_identity_script')