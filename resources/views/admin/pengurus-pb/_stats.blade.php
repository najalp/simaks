{{-- resources/views/admin/pengurus-pb/_stats.blade.php --}}

@php
    $user = auth()->user();
    
    $queryPengurus = \App\Models\PengurusPb::query();
    $queryAkun     = \App\Models\User::where('user_id', 'like', '63001%');

    if ($user->hasRole('pemprov')) {
        $idPengurus = intval(substr($user->user_id, -3));

        $queryPengurus->where('id', $idPengurus);
        $queryAkun->where('user_id', $user->user_id);
    }

    $totalInduk = $queryPengurus->count();
    $totalAkun  = $queryAkun->count();
    
    $totalExpired = (clone $queryPengurus)->where('masa_bakti_selesai', '<', date('Y'))->count();
@endphp

<div class="row">
    <div class="col-12 col-md-4 mb-4">
        <div class="card card-secondary h-100">
            <div class="card-body skew-shadow d-flex flex-column justify-content-between">
                <div>
                    <h1 class="fw-bold">{{ $totalInduk }}</h1>
                    <h5 class="op-8 mb-0">Total Induk Organisasi</h5>
                </div>
                <div class="pull-right mt-3 text-end">
                    <h3 class="fw-bold op-8 mb-0"><i class="fas fa-sitemap"></i></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4 mb-4">
        <div class="card card-success bg-info-gradient h-100">
            <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                <div>
                    <h1 class="fw-bold">{{ $totalAkun }}</h1>
                    <h5 class="op-8 mb-0">Akun Pengguna Aktif</h5>
                </div>
                <div class="pull-right mt-3 text-end">
                    <h3 class="fw-bold op-8 mb-0"><i class="fas fa-user-check"></i></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4 mb-4">
        <div class="card {{ $totalExpired > 0 ? 'card-danger bg-danger-gradient' : 'card-success bg-success-gradient' }} h-100">
            <div class="card-body curves-shadow d-flex flex-column justify-content-between">
                <div>
                    <h1 class="fw-bold">{{ $totalExpired }}</h1>
                    <h5 class="op-8 mb-0">
                        @if($totalExpired > 0)
                            Perlu Perpanjangan SK
                        @else
                            SK Masa Bakti Aman
                        @endif
                    </h5>
                </div>
                <div class="pull-right mt-3 text-end">
                    <h3 class="fw-bold op-8 mb-0">
                        @if($totalExpired > 0)
                            <i class="fas fa-exclamation-triangle"></i>
                        @else
                            <i class="fas fa-check-circle"></i>
                        @endif
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>