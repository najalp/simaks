{{-- resources/views/admin/dashboard_cross.blade.php --}}
<h4 class="section-title mt-5"><i class="fas fa-lightbulb text-primary me-2"></i>4. Insight Kesimpulan (Cross-Relational)</h4>
<div class="row g-3 mb-5">
    
    <div class="col-12 mb-2">
        <div class="card border-0 shadow-sm bg-primary-gradient text-white">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h5 class="fw-bold mb-1"><i class="fas fa-balance-scale me-2"></i>Rasio Pembinaan: Pelatih vs Atlet</h5>
                    <p class="mb-0 small op-8">Melihat perbandingan beban binaan pelatih di provinsi ini.</p>
                </div>
                <div class="text-end">
                    <h2 class="fw-bold mb-0">1 : {{ $rasioPelatihAtlet ?? 0 }}</h2>
                    <span class="small op-8">1 Pelatih membina rata-rata {{ $rasioPelatihAtlet ?? 0 }} Atlet</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100 insight-card">
            <div class="card-header bg-white border-bottom">
                <h6 class="fw-bold mb-0 text-dark small">Top 5 Wilayah Penyumbang Atlet</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-sm mb-0 align-middle">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th class="ps-3">Rank</th>
                                <th>Kabupaten / Kota</th>
                                <th class="text-center">Total Atlet</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topWilayah ?? [] as $index => $wil)
                                <tr>
                                    <td class="ps-3 fw-bold text-muted">#{{ $index + 1 }}</td>
                                    <td class="fw-bold text-dark">{{ $wil->nama_kabupaten }}</td>
                                    <td class="text-center"><span class="badge bg-primary">{{ $wil->jumlah }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Data belum tersedia</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100 insight-card" style="border-color: #ffc107 !important;">
            <div class="card-header bg-white border-bottom">
                <h6 class="fw-bold mb-0 text-dark small">Top 5 Cabor Prestasi Terbaik</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-sm mb-0 align-middle">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th class="ps-3" style="width: 10%;">Rank</th>
                                <th style="width: 35%;">Cabang Olahraga</th>
                                <th class="text-center" style="width: 15%;">🥇 Emas</th>
                                <th class="text-center" style="width: 15%;">🥈 Perak</th>
                                <th class="text-center" style="width: 15%;">🥉 Prg</th>
                                <th class="text-center" style="width: 10%;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topCaborMedali ?? [] as $index => $cm)
                                <tr>
                                    <td class="ps-3 fw-bold text-warning">#{{ $index + 1 }}</td>
                                    <td class="fw-bold text-dark text-truncate" style="max-width: 150px;" title="{{ $cm->nama_cabor }}">{{ $cm->nama_cabor }}</td>
                                    <td class="text-center"><span class="badge bg-warning text-dark w-100">{{ $cm->emas }}</span></td>
                                    <td class="text-center"><span class="badge bg-secondary text-white w-100">{{ $cm->perak }}</span></td>
                                    <td class="text-center"><span class="badge text-white w-100" style="background-color: #fd7e14;">{{ $cm->perunggu }}</span></td>
                                    <td class="text-center fw-bold">{{ $cm->total_medali }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-3">Data belum tersedia</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>