{{-- resources/views/admin/wasit/show/show_alamat.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">Alamat Lengkap</div>
    <div class="card-body">
        <div class="row">

            <div class="col-md-3 mb-3">
                <strong>Provinsi</strong>
                <p>{{ $wasit->provinsi->nama ?? $wasit->provinsi_kode ?? '-' }}</p>
            </div>

            <div class="col-md-3 mb-3">
                <strong>Kabupaten/Kota</strong>
                <p>{{ $wasit->kabupaten->nama ?? $wasit->kabupaten_kode ?? '-' }}</p>
            </div>

            <div class="col-md-3 mb-3">
                <strong>Kecamatan</strong>
                <p>{{ $wasit->kecamatan->nama ?? $wasit->kecamatan_kode ?? '-' }}</p>
            </div>

            <div class="col-md-3 mb-3">
                <strong>Desa/Kelurahan</strong>
                <p>{{ $wasit->desa->nama ?? $wasit->desa_kode ?? '-' }}</p>
            </div>

            <div class="col-md-12 mb-3">
                <strong>Alamat Detail</strong>
                <p>{{ $wasit->alamat_detail ?? '-' }}</p>
            </div>

        </div>
    </div>
</div>
