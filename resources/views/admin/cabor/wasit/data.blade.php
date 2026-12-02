{{-- resources/views/admin/cabor/wasit/data.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">
                <i class="fa fa-flag me-2"></i> Data Wasit Cabor: {{ $cabor->nama_cabor }}
            </h5>

            <a href="{{ route('admin.wasit.create', ['cabor_id' => $cabor->id]) }}"
               class="btn btn-primary btn-sm ms-3">
                <i class="fa fa-plus me-1"></i> Tambah Wasit
            </a>
        </div>

        {{-- SUB TABS --}}
        <ul class="nav nav-tabs mb-4" id="subWasitViewTabs">
            <li class="nav-item">
                <button class="nav-link active"
                    data-bs-toggle="tab"
                    data-bs-target="#cardsWasitTab">
                    <i class="fa fa-th-large me-1"></i> Card View
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#tableWasitTab">
                    <i class="fa fa-table me-1"></i> Tabel
                </button>
            </li>
        </ul>

        <div class="tab-content">

            {{-- CARD VIEW --}}
            <div class="tab-pane fade show active" id="cardsWasitTab">
                @include('admin.wasit.partials._cards_wasit', [
                    'items' => $wasits,
                    'cabor' => $cabor
                ])
            </div>

            {{-- TABLE VIEW --}}
            <div class="tab-pane fade" id="tableWasitTab">
                @include('admin.wasit.partials._table_wasit', [
                    'items' => $wasits,
                    'cabor' => $cabor
                ])
            </div>

        </div>

    </div>
</div>
