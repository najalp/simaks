{{-- resources/views/admin/cabor/pendukung/data.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">
                <i class="fa fa-user-md me-2"></i> Tenaga Pendukung Cabor: {{ $cabor->nama_cabor }}
            </h5>

            <a href="{{ route('admin.tenaga-pendukung.create', ['cabor_id' => $cabor->id]) }}"
               class="btn btn-primary btn-sm ms-3">
                <i class="fa fa-plus me-1"></i> Tambah Tenaga Pendukung
            </a>
        </div>

        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <button class="nav-link active"
                        data-bs-toggle="tab"
                        data-bs-target="#cardsPendukungTab">
                    <i class="fa fa-th-large me-1"></i> Card View
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#tablePendukungTab">
                    <i class="fa fa-table me-1"></i> Tabel
                </button>
            </li>
        </ul>

        <div class="tab-content">

            <div class="tab-pane fade show active" id="cardsPendukungTab">
                @include('admin.tenaga_pendukung.partials._cards_tenaga_pendukung', [
                    'items' => $pendukung
                ])
            </div>

            <div class="tab-pane fade" id="tablePendukungTab">
                @include('admin.tenaga_pendukung.partials._table_tenaga_pendukung', [
                    'items' => $pendukung
                ])
            </div>

        </div>

    </div>
</div>

