{{-- resources/views/admin/pelatih/show/show_alamat.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">Alamat Lengkap</div>
    <div class="card-body">
        <div class="row">

            <div class="col-md-3 mb-3">
                <strong>Provinsi</strong>
                <p>{{ $pelatih->provinsi->nama ?? $pelatih->provinsi_kode ?? '-' }}</p> 
            </div>
            <div class="col-md-3 mb-3">
                <strong>Kabupaten/Kota</strong>
                <p>{{ $pelatih->kabupaten->nama ?? $pelatih->kabupaten_kode ?? '-' }}</p>
            </div>
            <div class="col-md-3 mb-3">
                <strong>Kecamatan</strong>
                <p>{{ $pelatih->kecamatan->nama ?? $pelatih->kecamatan_kode ?? '-' }}</p>
            </div>
            <div class="col-md-3 mb-3">
                <strong>Desa/Kelurahan</strong>
                <p>{{ $pelatih->desa->nama ?? $pelatih->desa_kode ?? '-' }}</p>
            </div>
            <div class="col-md-12 mb-3">
                <strong>Alamat Detail</strong>
                <p>{{ $pelatih->alamat_detail ?? '-' }}</p>
            </div>

        </div>
    </div>
</div>