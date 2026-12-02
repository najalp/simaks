{{-- resources/views/admin/menus/_stats.blade.php --}}
<div class="row mb-4">
    <div class="col-12 col-md-4 mb-4 mb-md-0">
        <div class="card card-secondary h-100">
            <div class="card-body skew-shadow d-flex flex-column justify-content-between">
                <div>
                    <h1 class="fw-bold">{{ \App\Models\Menu::count() }}</h1>
                    <h5 class="op-8 mb-0">Total Menu</h5>
                </div>
                <div class="pull-right mt-3 text-end"><h3 class="fw-bold op-8 mb-0"><i class="fas fa-bars"></i></h3></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4 mb-4 mb-md-0">
        <div class="card card-warning bg-warning-gradient h-100">
            <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                <div>
                    <h1 class="fw-bold">{{ \App\Models\Menu::whereNotNull('route')->where('route', '!=', '#')->count() }}</h1>
                    <h5 class="op-8 mb-0">Route Aktif</h5>
                </div>
                <div class="pull-right mt-3 text-end"><h3 class="fw-bold op-8 mb-0"><i class="fas fa-link"></i></h3></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card card-success bg-success-gradient h-100">
            <div class="card-body curves-shadow d-flex flex-column justify-content-between">
                <div>
                    <h1 class="fw-bold">{{ \App\Models\Menu::whereNotNull('permission_name')->count() }}</h1>
                    <h5 class="op-8 mb-0">Permission</h5>
                </div>
                <div class="pull-right mt-3 text-end"><h3 class="fw-bold op-8 mb-0"><i class="fas fa-user-shield"></i></h3></div>
            </div>
        </div>
    </div>
</div>