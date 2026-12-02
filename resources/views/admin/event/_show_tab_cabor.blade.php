{{-- resources/views/admin/event/_show_tab_cabor.blade.php --}}

@php
    $groupedEventCabors = $event->eventCabors->groupBy(function($item) {
        return $item->cabor->nama_cabor ?? 'Lainnya';
    });

    $totalCaborUnik = $groupedEventCabors->count();
    $totalNomor = $event->eventCabors->sum(function($ec) { return $ec->nomors->count(); });
    $totalSpesialis = $event->eventCabors->sum(function($ec) {
        return $ec->nomors->sum(function($nm) { return $nm->spesialis->count(); });
    });
@endphp

<div class="tab-pane fade show active" id="cabor" role="tabpanel">
    
    <div class="row g-3 mb-4">
        {{-- Total Cabor --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #1572e8 !important;">
                <div class="card-body d-flex align-items-center p-3">
                    <div class="bg-primary-gradient p-3 rounded-circle text-white me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-medal fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold small mb-1">Total Cabor</h6>
                        <h4 class="mb-0 fw-bold text-dark">{{ $totalCaborUnik }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #31ce36 !important;">
                <div class="card-body d-flex align-items-center p-3">
                    <div class="bg-success-gradient p-3 rounded-circle text-white me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fa fa-flag fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold small mb-1">Total Nomor Tanding</h6>
                        <h4 class="mb-0 fw-bold text-dark">{{ $totalNomor }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #ffad46 !important;">
                <div class="card-body d-flex align-items-center p-3">
                    <div class="bg-warning-gradient p-3 rounded-circle text-white me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-list-ol fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold small mb-1">Total Kelas / Kategori</h6>
                        <h4 class="mb-0 fw-bold text-dark">{{ $totalSpesialis }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-info border-0 shadow-sm mb-4">
        <div class="d-flex">
            <div class="me-3">
                <i class="fas fa-info-circle fa-2x"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1">Informasi Pengelolaan</h6>
                <p class="mb-0 small">
                    Di bawah ini adalah daftar Cabang Olahraga beserta Nomor dan Kelas yang dipertandingkan pada Event ini.
                </p>
            </div>
        </div>
    </div>

    @if(!auth()->user()->hasRole('atlet'))
    <div class="mb-4">
        <a href="{{ route('admin.event.cabor.index', $event->id) }}" class="btn btn-primary shadow-sm fw-bold">
            <i class="fas fa-cog me-2"></i> Kelola Cabor & Nomor Tanding
        </a>
    </div>
    @endif

    @forelse($groupedEventCabors as $caborName => $groupItems)
        
        @php
            $totalNomorInCabor = $groupItems->sum(function($ec) {
                return $ec->nomors->count();
            });
        @endphp

        <div class="card border-0 shadow-sm mb-4">
            
            <div class="card-header bg-white py-3 border-bottom border-primary border-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary-gradient p-2 rounded me-2 shadow-sm text-white" style="width: 32px; height: 32px; display:flex; justify-content:center; align-items:center;">
                            <i class="fas fa-medal" style="font-size: 14px;"></i>
                        </div>
                        <h5 class="card-title fw-bold text-primary mb-0 text-uppercase">
                            {{ $caborName }}
                        </h5>
                    </div>
                    <span class="badge bg-light text-primary border border-primary">{{ $totalNomorInCabor }} Nomor Tanding</span>
                </div>
            </div>

            <div class="card-body px-0 pb-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-top mb-0">
                        <thead class="bg-light text-center text-uppercase font-weight-bold text-muted small">
                            <tr>
                                <th width="5%">No</th>
                                <th width="40%" class="text-start ps-4">Nomor Tanding</th>
                                <th width="55%" class="text-start">Daftar Spesialisasi / Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            
                            @foreach($groupItems as $ec)
                                @forelse($ec->nomors as $nm)
                                    <tr>
                                        <td class="text-center text-muted fw-bold">{{ $no++ }}</td>
                                        <td class="ps-4">
                                            <span class="fw-bold text-dark">{{ $nm->nomor->no_cabor }}</span>
                                            @if(!empty($nm->nomor->gender))
                                                <span class="text-muted ms-1 small" style="font-size: 11px;">
                                                    <i class="fas fa-{{ $nm->nomor->gender == 'putra' ? 'mars text-primary' : 'venus text-danger' }}"></i>
                                                    ({{ ucfirst($nm->nomor->gender) }})
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($nm->spesialis->count() > 0)
                                                <ol class="mb-0 ps-3 small text-dark">
                                                    @foreach($nm->spesialis as $sp)
                                                        <li class="mb-1">{{ $sp->spesialis->spesialis }}</li>
                                                    @endforeach
                                                </ol>
                                            @else
                                                <span class="text-muted small fst-italic opacity-50">- Tidak ada kelas spesifik -</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                @endforelse
                            @endforeach

                            @if($totalNomorInCabor == 0)
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">
                                        Belum ada nomor tanding yang dipilih untuk Cabor ini.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-3"><i class="fas fa-folder-open fa-3x opacity-25 text-muted"></i></div>
                <h6 class="fw-bold text-muted">Belum ada Cabang Olahraga</h6>
                @if(!auth()->user()->hasRole('atlet'))
                    <p class="small text-muted mb-0">Klik tombol "Kelola Cabor & Nomor Tanding" untuk menambahkan data.</p>
                @endif
            </div>
        </div>
    @endforelse

</div>