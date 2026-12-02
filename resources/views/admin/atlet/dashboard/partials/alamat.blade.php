{{-- resources/views/admin/atlet/dashboard/partials/alamat.blade.php --}}
<div class="content-section">
    <h3 class="section-title">
        <i class="fas fa-map-marker-alt"></i>
        Alamat
    </h3>
    
    <div class="info-grid">
        <div class="info-item">
            <label>Provinsi</label>
            <p>{{ $atlet->provinsi->nama ?? '-' }}</p>
        </div>
        
        <div class="info-item">
            <label>Kabupaten/Kota</label>
            <p>{{ $atlet->kabupaten->nama ?? '-' }}</p>
        </div>
        
        <div class="info-item">
            <label>Kecamatan</label>
            <p>{{ $atlet->kecamatan->nama ?? '-' }}</p>
        </div>
        
        <div class="info-item">
            <label>Desa/Kelurahan</label>
            <p>{{ $atlet->desa->nama ?? '-' }}</p>
        </div>
        
        <div class="info-item full-width">
            <label>Alamat Detail</label>
            <p>{{ $atlet->alamat_detail ?: '-' }}</p>
        </div>
    </div>
</div>

<style>
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.info-item {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    border-left: 3px solid #007bff;
}

.info-item.full-width {
    grid-column: 1 / -1;
}

.info-item label {
    display: block;
    font-size: 0.875rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.info-item p {
    margin: 0;
    font-size: 1rem;
    color: #212529;
    font-weight: 500;
}
</style>