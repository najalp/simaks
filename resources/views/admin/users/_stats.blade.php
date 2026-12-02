{{-- resources/views/admin/users/_stats.blade.php --}}
<div class="row">
    <div class="col-12 col-md-4 mb-4">
        <div class="card card-secondary h-100">
            <div class="card-body skew-shadow d-flex flex-column justify-content-between">
                <div>
                    <h1 class="fw-bold">{{ $totalUsers ?? \App\Models\User::count() }}</h1>
                    <h5 class="op-8 mb-0">Total Pengguna</h5>
                </div>
                <div class="pull-right mt-3 text-end">
                    <h3 class="fw-bold op-8 mb-0"><i class="fas fa-users"></i></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4 mb-4">
        <div class="card card-secondary bg-secondary-gradient h-100">
            <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                <div>
                    <h1 class="fw-bold">{{ $totalRoles ?? \Spatie\Permission\Models\Role::count() }}</h1>
                    <h5 class="op-8 mb-0">Total Role (Hak Akses)</h5>
                </div>
                <div class="pull-right mt-3 text-end">
                    <h3 class="fw-bold op-8 mb-0"><i class="fas fa-user-tag"></i></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4 mb-4">
        <div class="card card-secondary bg-secondary-gradient h-100">
            <div class="card-body curves-shadow d-flex flex-column justify-content-between">
                <div>
                    <h1 class="fw-bold">{{ $newUsers ?? \App\Models\User::whereMonth('created_at', date('m'))->count() }}</h1>
                    <h5 class="op-8 mb-0">User Baru (Bulan Ini)</h5>
                </div>
                <div class="pull-right mt-3 text-end">
                    <h3 class="fw-bold op-8 mb-0"><i class="fa fa-plus" aria-hidden="true"></i></h3>
                </div>
            </div>
        </div>
    </div>
</div>