{{-- resources/views/admin/dashboard_produktivitas.blade.php --}}
<h4 class="section-title mt-5"><i class="fas fa-trophy text-primary me-2"></i>3. Produktivitas Event & Pencapaian</h4>
<div class="row g-3 mb-4">
    
    <div class="col-md-4">
        <div class="row g-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-info-gradient text-white">
                    <div class="card-body d-flex justify-content-between align-items-center p-3">
                        <div>
                            <h6 class="fw-bold mb-1">Event Selesai</h6>
                            <h3 class="fw-bold mb-0">{{ $eventSelesai ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-check-circle fa-2x op-5"></i>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-warning-gradient text-dark">
                    <div class="card-body d-flex justify-content-between align-items-center p-3">
                        <div>
                            <h6 class="fw-bold mb-1">Sedang Berlangsung</h6>
                            <h3 class="fw-bold mb-0">{{ $eventLive ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-spinner fa-spin fa-2x op-5"></i>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-secondary-gradient text-white">
                    <div class="card-body d-flex justify-content-between align-items-center p-3">
                        <div>
                            <h6 class="fw-bold mb-1">Akan Datang</h6>
                            <h3 class="fw-bold mb-0">{{ $eventUpcoming ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-calendar-alt fa-2x op-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <h6 class="fw-bold mb-0 text-dark small">Tren Perolehan Medali Berdasarkan Event Terakhir</h6>
            </div>
            <div class="card-body">
                <div style="height: 250px;"><canvas id="medaliEventChart"></canvas></div>
            </div>
        </div>
    </div>

</div>