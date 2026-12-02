{{-- resources/views/admin/dashboard_organisasi.blade.php --}}
<h4 class="section-title mt-5"><i class="fas fa-sitemap text-primary me-2"></i>2. Kesehatan Organisasi & Pembinaan</h4>
<div class="row g-3 mb-4">
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 insight-card" style="border-color: #f3545d !important;">
            <div class="card-header bg-white"><h6 class="fw-bold mb-0 text-dark small">Status Legalitas SK Pengurus PB</h6></div>
            <div class="card-body text-center">
                <div style="height: 180px;"><canvas id="skChart"></canvas></div>
                <div class="mt-3 small text-muted">
                    Pengurus dengan SK mati (Expired) masuk dalam zona merah dan perlu teguran/perpanjangan.
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between">
                <h6 class="fw-bold mb-0 text-dark small">Rasio Keaktifan: Top 10 Cabor (Berdasarkan Jumlah Atlet)</h6>
                <span class="badge bg-light text-primary border">{{ $totalCaborAktif ?? 0 }} Cabor Punya Atlet</span>
            </div>
            <div class="card-body">
                <div style="height: 220px;"><canvas id="topCaborChart"></canvas></div>
            </div>
        </div>
    </div>

</div>