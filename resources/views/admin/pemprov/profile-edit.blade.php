{{-- resources/views/admin/pemprov/profile-edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Profil Pemprov')

@section('content')

<div class="d-flex align-items-center justify-content-between flex-wrap pt-2 pb-3">
    <div>
        <h3 class="fw-bold mb-1">Edit Profil Pemprov</h3>
        <h6 class="text-muted">Perbarui informasi resmi Pemerintah Provinsi Cabang Olahraga.</h6>
    </div>

    <a href="{{ route('admin.pemprov.profile') }}" class="btn btn-secondary">
        <i class="fa fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-light">
        <h4 class="card-title mb-0">
            <i class="fa fa-edit me-1"></i> Formulir Edit Profil
        </h4>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('admin.pemprov.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label class="form-label">Nama Pemprov</label>
                <input type="text" name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $pemprov->nama) }}" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email Resmi</label>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $pemprov->email) }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru (opsional)</label>
                <div class="input-group">
                    <input id="password" type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Biarkan kosong jika tidak diubah">
                    <button type="button" class="btn btn-outline-secondary btn-toggle-password"
                            data-toggle-target="#password">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password Baru</label>
                <div class="input-group">
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi Password Baru">
                    <button type="button" class="btn btn-outline-secondary btn-toggle-password"
                            data-toggle-target="#password_confirmation">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Logo Pemprov</label>
                <input type="file" name="logo" class="form-control">
                <div class="form-text text-muted">Kosongkan jika tidak ingin mengubah logo.</div>

                @if ($pemprov->logo)
                    <img src="{{ asset('storage/' . $pemprov->logo) }}" 
                         class="img-fluid rounded shadow-sm mt-2" 
                         style="max-height: 100px;">
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Wilayah Administratif</label>

                <div class="row">
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Provinsi</label>
                        <select id="provinsi" name="provinsi_kode" class="form-select" required></select>
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label">Kabupaten/Kota</label>
                        <select id="kabupaten" name="kabupaten_kode" class="form-select" required></select>
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label">Kecamatan</label>
                        <select id="kecamatan" name="kecamatan_kode" class="form-select" required></select>
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label">Desa/Kelurahan</label>
                        <select id="desa" name="desa_kode" class="form-select" required></select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Lengkap Kantor</label>
                <textarea name="alamat_detail" class="form-control" rows="3">{{ old('alamat_detail', $pemprov->alamat_detail) }}</textarea>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-success me-2">
                    <i class="fa fa-save me-1"></i> Simpan Perubahan
                </button>
                <button type="reset" class="btn btn-danger">Reset</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
$(function () {
    console.log('✅ Script edit profil pemprov aktif');

    const selectedProv = "{{ $pemprov->provinsi_kode }}";
    const selectedKab = "{{ $pemprov->kabupaten_kode }}";
    const selectedKec = "{{ $pemprov->kecamatan_kode }}";
    const selectedDesa = "{{ $pemprov->desa_kode }}";

    $.getJSON('/admin/provinsi', function(data) {
        $.each(data, function(_, item) {
            $('#provinsi').append(
                `<option value="${item.kode}" ${item.kode == selectedProv ? 'selected':''}>${item.nama}</option>`
            );
        });
        if (selectedProv) loadKabupaten(selectedProv);
    });

    function loadKabupaten(kode) {
        $.getJSON(`/admin/kabupaten/${kode}`, function(data) {
            $('#kabupaten').empty().append(`<option value="">-- Pilih Kabupaten/Kota --</option>`);
            $.each(data, function(_, item) {
                $('#kabupaten').append(
                    `<option value="${item.kode}" ${item.kode == selectedKab ? 'selected':''}>${item.nama}</option>`
                );
            });
            if (selectedKab) loadKecamatan(selectedKab);
        });
    }

    function loadKecamatan(kode) {
        $.getJSON(`/admin/kecamatan/${kode}`, function(data) {
            $('#kecamatan').empty().append(`<option value="">-- Pilih Kecamatan --</option>`);
            $.each(data, function(_, item) {
                $('#kecamatan').append(
                    `<option value="${item.kode}" ${item.kode == selectedKec ? 'selected':''}>${item.nama}</option>`
                );
            });
            if (selectedKec) loadDesa(selectedKec);
        });
    }

    function loadDesa(kode) {
        $.getJSON(`/admin/desa/${kode}`, function(data) {
            $('#desa').empty().append(`<option value="">-- Pilih Desa/Kelurahan --</option>`);
            $.each(data, function(_, item) {
                $('#desa').append(
                    `<option value="${item.kode}" ${item.kode == selectedDesa ? 'selected':''}>${item.nama}</option>`
                );
            });
        });
    }

    $(document).on('click', '.btn-toggle-password', function () {
        const target = $(this).data('toggle-target');
        const input = $(target);
        const icon = $(this).find('i');

        input.attr('type', input.attr('type') === 'password' ? 'text' : 'password');
        icon.toggleClass('fa-eye fa-eye-slash');
    });
});
</script>
@endpush

@endsection
