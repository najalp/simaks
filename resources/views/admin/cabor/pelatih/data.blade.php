{{-- resources/views/admin/cabor/pelatih/data.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">
                <i class="fa fa-user-tie me-2"></i> Data Pelatih Cabor: {{ $cabor->nama_cabor }}
            </h5>

            <a href="{{ route('admin.pelatih.create', ['cabor_id' => $cabor->id]) }}"
               class="btn btn-primary btn-sm ms-3">
                <i class="fa fa-plus me-1"></i> Tambah Pelatih
            </a>
        </div>

        <ul class="nav nav-tabs mb-4" id="subPelatihViewTabs">
            <li class="nav-item">
                <button class="nav-link active"
                        data-bs-toggle="tab"
                        data-bs-target="#cardsPelatihTab">
                    <i class="fa fa-th-large me-1"></i> Card View
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#tablePelatihTab">
                    <i class="fa fa-table me-1"></i> Tabel
                </button>
            </li>
        </ul>

        <div class="tab-content">

            <div class="tab-pane fade show active" id="cardsPelatihTab">
                @include('admin.pelatih.partials._cards_pelatih', [
                    'pelatihs' => $pelatihs ?? $atlets,
                    'cabor'    => $cabor
                ])
            </div>

            <div class="tab-pane fade" id="tablePelatihTab">
                @include('admin.pelatih.partials._table', [
                    'pelatihs' => $pelatihs ?? $atlets,
                    'cabor'    => $cabor
                ])
            </div>

        </div>

    </div>
</div>
