{{-- resources/views/admin/kategori_tests/_navbar.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm rounded mb-3 px-3 w-100">
    <div class="container-fluid">

        <div class="navbar-nav flex-row">
            <a href="{{ route('admin.kategori-tes.index') }}"
               class="btn me-2 {{ Request::routeIs('admin.kategori-tes.*') ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fa fa-layer-group me-1"></i>
                Kategori Tes
            </a>
            <a href="{{ route('admin.kategori-tes-cabor.index') }}"
               class="btn me-2 {{ Request::routeIs('admin.kategori-tes-cabor.*') ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fa fa-link me-1"></i>
                Kategori Tes Cabor
            </a>
            <a href="{{ route('admin.parameter-tests.index') }}"
               class="btn me-2 {{ Request::routeIs('admin.parameter-tests.*') ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fa fa-list me-1"></i>
                Parameter Tes
            </a>
            <a href="{{ route('admin.hasil-tests.index') }}"
               class="btn me-2 
               {{ Request::routeIs('admin.hasil-tests.index') 
               || Request::routeIs('admin.hasil-tests.create') 
                   ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fa fa-vials me-1"></i>
                Input Hasil Tes
            </a>
            <a href="{{ route('admin.hasil-tests.rekap', 1) }}"
               class="btn {{ Request::routeIs('admin.hasil-tests.rekap') ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fa fa-chart-line me-1"></i>
                Rekap & Analisis
            </a>
        </div>
    </div>
</nav>

<style>
    nav.navbar {
        width: 100% !important;
    }
</style>

