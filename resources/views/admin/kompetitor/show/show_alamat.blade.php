{{-- resources/views/admin/kompetitor/show/show_alamat.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">Alamat Lengkap</div>

    <div class="card-body">
        <div class="row">

            <div class="col-md-3 mb-3">
                <strong>Provinsi</strong>
                <p>{{ $kompetitor->provinsi->nama ?? '-' }}</p>
            </div>

            <div class="col-md-3 mb-3">
                <strong>Kabupaten/Kota</strong>
                <p>{{ $kompetitor->kabupaten->nama ?? '-' }}</p>
            </div>

            <div class="col-md-3 mb-3">
                <strong>Kecamatan</strong>
                <p>{{ $kompetitor->kecamatan->nama ?? '-' }}</p>
            </div>

            <div class="col-md-3 mb-3">
                <strong>Desa/Kelurahan</strong>
                <p>{{ $kompetitor->desa->nama ?? '-' }}</p>
            </div>

            <div class="col-md-12 mb-3">
                <strong>Alamat Lengkap</strong>
                <p>{{ $kompetitor->alamat_detail ?? '-' }}</p>
            </div>

        </div>
    </div>
</div>
