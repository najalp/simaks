{{-- resources/views/admin/kompetitor/partials/form_alamat.blade.php --}}
@php 
    $get = fn($k) => old($k, isset($kompetitor) ? $kompetitor->$k : null); 
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">Alamat Lengkap Kompetitor</div>

    <div class="card-body">

        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Provinsi</label>
                <select id="provinsi" name="provinsi_kode" class="form-select" required>
                    <option value="">-- Pilih Provinsi --</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Kabupaten / Kota</label>
                <select id="kabupaten" name="kabupaten_kode" class="form-select" required>
                    <option value="">-- Pilih Kabupaten/Kota --</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Kecamatan</label>
                <select id="kecamatan" name="kecamatan_kode" class="form-select" required>
                    <option value="">-- Pilih Kecamatan --</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Desa / Kelurahan</label>
                <select id="desa" name="desa_kode" class="form-select" required>
                    <option value="">-- Pilih Desa/Kelurahan --</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Lengkap</label>
            <textarea name="alamat_detail" class="form-control" rows="3">{{ $get('alamat_detail') }}</textarea>
        </div>

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const selectedProv = "{{ $get('provinsi_kode') }}";
    const selectedKab  = "{{ $get('kabupaten_kode') }}";
    const selectedKec  = "{{ $get('kecamatan_kode') }}";
    const selectedDesa = "{{ $get('desa_kode') }}";

    fetch('/admin/provinsi')
        .then(res => res.json())
        .then(data => {
            let prov = document.getElementById('provinsi');
            prov.innerHTML = '<option value="">-- Pilih Provinsi --</option>';

            data.forEach(item => {
                prov.innerHTML += `<option value="${item.kode}" ${item.kode == selectedProv ? 'selected' : ''}>${item.nama}</option>`;
            });

            if (selectedProv) loadKabupaten(selectedProv);
        });

    function loadKabupaten(kode) {
        fetch(`/admin/kabupaten/${kode}`)
            .then(res => res.json())
            .then(data => {
                let kab = document.getElementById('kabupaten');
                kab.innerHTML = '<option value="">-- Pilih Kabupaten/Kota --</option>';

                data.forEach(item => {
                    kab.innerHTML += `<option value="${item.kode}" ${item.kode == selectedKab ? 'selected':''}>${item.nama}</option>`;
                });

                if (selectedKab) loadKecamatan(selectedKab);
            });
    }

    function loadKecamatan(kode) {
        fetch(`/admin/kecamatan/${kode}`)
            .then(res => res.json())
            .then(data => {
                let kec = document.getElementById('kecamatan');
                kec.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';

                data.forEach(item => {
                    kec.innerHTML += `<option value="${item.kode}" ${item.kode == selectedKec ? 'selected':''}>${item.nama}</option>`;
                });

                if (selectedKec) loadDesa(selectedKec);
            });
    }

    function loadDesa(kode) {
        fetch(`/admin/desa/${kode}`)
            .then(res => res.json())
            .then(data => {
                let desa = document.getElementById('desa');
                desa.innerHTML = '<option value="">-- Pilih Desa/Kelurahan --</option>';

                data.forEach(item => {
                    desa.innerHTML += `<option value="${item.kode}" ${item.kode == selectedDesa ? 'selected':''}>${item.nama}</option>`;
                });
            });
    }

    document.getElementById('provinsi').addEventListener('change', function () {
        loadKabupaten(this.value);
    });

    document.getElementById('kabupaten').addEventListener('change', function () {
        loadKecamatan(this.value);
    });

    document.getElementById('kecamatan').addEventListener('change', function () {
        loadDesa(this.value);
    });

});
</script>
@endpush
