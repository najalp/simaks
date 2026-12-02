{{-- resources/views/admin/cabor/atlet/data.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">
                <i class="fa fa-users me-2"></i> Data Atlet Cabor: {{ $cabor->nama_cabor }}
            </h5>

            <a href="{{ route('admin.atlet.create', ['cabor_id' => $cabor->id]) }}"
               class="btn btn-primary btn-sm ms-3">
                <i class="fa fa-plus me-1"></i> Tambah Atlet
            </a>
        </div>

        <ul class="nav nav-tabs mb-4" id="subAtletTabs">
            <li class="nav-item">
                <button class="nav-link active"
                        data-bs-toggle="tab"
                        data-bs-target="#cardsAtletTab">
                    <i class="fa fa-th-large me-1"></i> Card View
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#tableAtletTab">
                    <i class="fa fa-table me-1"></i> Tabel
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="cardsAtletTab">
                @include('admin.atlet.partials._cards_atlet', [
                    'atlets' => $atlets,
                    'cabor'  => $cabor    
                ])
            </div>

            <div class="tab-pane fade" id="tableAtletTab">
                @include('admin.atlet.partials._table_atlet', [
                    'atlets' => $atlets,
                    'cabor'  => $cabor   
                ])
            </div>

        </div>

    </div>
</div>
