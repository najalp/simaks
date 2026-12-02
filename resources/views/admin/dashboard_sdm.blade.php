{{-- resources/views/admin/dashboard_sdm.blade.php --}}
<h4 class="section-title mt-5"><i class="fas fa-users text-primary me-2"></i>1. Kekuatan SDM Olahraga</h4>
<div class="row g-3 mb-4">
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-3">
                <h6 class="text-muted fw-bold mb-1">Atlet Terdaftar</h6>
                <h3 class="fw-bold text-success mb-0">{{ $totalAtlet ?? 0 }}</h3>
                <div class="small text-muted mt-2">
                    <span class="text-primary"><i class="fas fa-arrow-up"></i> {{ $atletAktif ?? 0 }} Aktif</span> | 
                    <span class="text-danger">{{ $atletPasif ?? 0 }} Pasif</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-3">
                <h6 class="text-muted fw-bold mb-1">Pelatih</h6>
                <h3 class="fw-bold text-primary mb-0">{{ $totalPelatih ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-3">
                <h6 class="text-muted fw-bold mb-1">Wasit & Juri</h6>
                <h3 class="fw-bold text-warning mb-0">{{ $totalWasit ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-3">
                <h6 class="text-muted fw-bold mb-1">Tenaga Pendukung</h6>
                <h3 class="fw-bold text-info mb-0">{{ $totalTp ?? 0 }}</h3>
                <div class="small text-muted mt-1">Medis, Masseuse, Mekanik, dll</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="fw-bold mb-0 text-dark small">Rasio Gender Keseluruhan SDM</h6></div>
            <div class="card-body">
                <div style="height: 200px;"><canvas id="genderChart"></canvas></div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="fw-bold mb-0 text-dark small">Kualitas SDM: Distribusi Lisensi Pelatih & Wasit</h6></div>
            <div class="card-body">
                <div style="height: 200px;"><canvas id="licenseChart"></canvas></div>
            </div>
        </div>
    </div>
</div>