{{-- resources/views/admin/tenaga_pendukung/show/show_alamat.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">Alamat Lengkap</div>
    <div class="card-body">
        <div class="row">

            <div class="col-md-3 mb-3">
                <strong>Provinsi</strong>
                <p>{{ $tenaga->provinsi->nama ?? '-' }}</p>
            </div>

            <div class="col-md-3 mb-3">
                <strong>Kabupaten/Kota</strong>
                <p>{{ $tenaga->kabupaten->nama ?? '-' }}</p>
            </div>

            <div class="col-md-3 mb-3">
                <strong>Kecamatan</strong>
                <p>{{ $tenaga->kecamatan->nama ?? '-' }}</p>
            </div>

            <div class="col-md-3 mb-3">
                <strong>Desa/Kelurahan</strong>
                <p>{{ $tenaga->desa->nama ?? '-' }}</p>
            </div>

            <div class="col-md-12 mb-3">
                <strong>Alamat Detail</strong>
                <p>{{ $tenaga->alamat_detail ?? '-' }}</p>
            </div>

        </div>
    </div>
</div>
