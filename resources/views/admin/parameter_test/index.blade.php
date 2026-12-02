{{-- resources/views/admin/parameter_test/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Parameter Tes')

@section('content')

<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-3">
    <div>
        <h3 class="fw-bold mb-1">Manajemen Parameter Tes</h3>
        <h6 class="text-muted">
            Pilih Cabang Olahraga dan Kategori Tes untuk melihat daftar parameter.
        </h6>
    </div>
</div>

<div class="mb-3">
    @include('admin.kategori_tests._navbar')
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-dark text-white fw-semibold">
                <i class="fa fa-dumbbell me-2"></i> Cabang Olahraga
            </div>
            <div class="list-group list-group-flush" id="sidebar-cabor">
                @forelse ($cabors as $cabor)
                    <a href="{{ route('admin.parameter-tests.index', ['cabor' => $cabor->id]) }}"
                       class="list-group-item list-group-item-action fw-semibold d-flex justify-content-between align-items-center
                            {{ isset($selectedCabor) && $selectedCabor == $cabor->id ? 'active bg-primary text-white' : '' }}">
                        <span>
                            <i class="fa fa-running me-2 text-secondary"></i>
                            {{ $cabor->nama_cabor }}
                        </span>
                        <i class="fa fa-angle-right small"></i>
                    </a>
                    @if (isset($selectedCabor) && $selectedCabor == $cabor->id)
                        <div class="kategori-container">
                            <div class="list-group list-group-flush ms-3 kategori-list small py-1">

                                @if ($kategoriList->isEmpty())
                                    <div class="text-muted ps-2 py-2 small">
                                        <i class="fa fa-info-circle me-1"></i>
                                        Tidak ada kategori untuk cabor ini.
                                    </div>
                                @else
                                    @foreach ($kategoriList as $k)
                                        <a href="{{ route('admin.parameter-tests.index', ['cabor' => $cabor->id, 'kategori' => $k->id]) }}"
                                           class="list-group-item list-group-item-action kategori-item small
                                                  {{ isset($selectedKategori) && (int)$selectedKategori === (int)$k->id ? 'active bg-primary text-white' : '' }}">
                                            <i class="fa fa-angle-right me-1 text-secondary"></i>
                                            {{ $k->nama_kategori }}
                                        </a>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="p-3 text-center text-muted small">
                        <i class="fa fa-info-circle me-1"></i> Belum ada data cabang olahraga.
                    </div>
                @endforelse

            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">Parameter Tes</h4>
                        <small class="text-muted">
                            Pilih <strong>Cabang Olahraga</strong> dan <strong>Kategori Tes</strong> pada sidebar.
                        </small>
                    </div>
                    @php
                        $createRouteParams = [];
                        if (isset($selectedCabor) && $selectedCabor) {
                            $createRouteParams['cabor'] = $selectedCabor;
                        }
                        if (isset($selectedKategori) && $selectedKategori) {
                            $createRouteParams['kategori'] = $selectedKategori;
                        }
                    @endphp
                    <a href="{{ route('admin.parameter-tests.create', $createRouteParams) }}"
                       class="btn btn-primary btn-sm">
                        <i class="fa fa-plus me-1"></i>
                        Tambah Parameter
                    </a>
                </div>

                <div id="parameter-table-container" class="pt-4">
                    @if (!isset($selectedCabor))
                        <div class="text-center text-muted py-4">
                            <i class="fa fa-info-circle me-1"></i>
                            Pilih cabang olahraga terlebih dahulu.
                        </div>
                    @elseif (isset($selectedCabor) && !isset($selectedKategori))
                        <div class="text-center text-muted py-4">
                            <i class="fa fa-info-circle me-1"></i>
                            Pilih kategori tes untuk melihat parameter.
                        </div>

                    @else
                        @include('admin.parameter_test.partials._table', [
                            'parameterTests' => $parameterTests
                        ])
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(el => new bootstrap.Tooltip(el));
});
</script>
@endpush

