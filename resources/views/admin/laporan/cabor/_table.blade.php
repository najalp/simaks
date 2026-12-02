{{-- resources/views/admin/laporan/cabor/_table.blade.php --}}

<style>
    .bg-group-personal { background-color: #f8f9fa !important; }
    .bg-group-kontak { background-color: #fff3cd !important; } 
    .bg-group-ktp { background-color: #cff4fc !important; } 
    .bg-group-profesi { background-color: #d1e7dd !important; } 
    
    .table-hover tbody tr:hover td.bg-group-personal { background-color: #e9ecef !important; }
    .table-hover tbody tr:hover td.bg-group-kontak { background-color: #ffe69c !important; }
    .table-hover tbody tr:hover td.bg-group-ktp { background-color: #b6effb !important; }
    .table-hover tbody tr:hover td.bg-group-profesi { background-color: #badbcc !important; }

    .filter-row .form-select-sm {
        font-size: 11px !important;
        border: 1px solid #ebedf2 !important;
    }
    
    .filter-row label.small {
        font-size: 9.5px !important;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }
</style>

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <form action="{{ route('admin.laporan.cabor') }}" method="GET" id="form-filter-laporan" class="m-0">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center flex-grow-1" style="min-width: 200px;">
                    <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">
                        <i class="fas fa-list me-2 text-primary"></i>Rekapitulasi Data Cabor
                    </h4>
                </div>
                
                <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                    <div class="input-group input-group-sm shadow-sm" style="width: 220px;">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fa fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" 
                               placeholder="Cari Nama Cabor..." 
                               value="{{ request('search') }}">
                    </div>

                    <div class="mx-1 border-start h-100" style="min-height: 25px;"></div>

                    <button type="button" class="btn btn-primary btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" data-bs-toggle="modal" data-bs-target="#importModalCabor" title="Import Data Excel">
                        <i class="fas fa-file-import me-1"></i> Import
                    </button>

                    <button type="button" class="btn btn-success btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExport('excel')" title="Export ke Excel">
                        <i class="fas fa-file-excel"></i>
                    </button>
                    <button type="button" class="btn btn-danger btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExport('pdf')" title="Export ke PDF">
                        <i class="fas fa-file-pdf"></i>
                    </button>

                    @if(request('search'))
                        <a href="{{ route('admin.laporan.cabor') }}" class="btn btn-outline-danger btn-sm shadow-sm" title="Reset Pencarian"><i class="fa fa-times"></i></a>
                    @endif
                </div>
            </div>
        </div>
    </form>
    
    <div class="card-body px-3 pb-3 mt-2" style="overflow: hidden;">
        <div class="table-responsive pb-2" style="border: 1px solid #ebedf2; border-radius: 5px; min-height: 350px;">
            <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" style="font-size: 12px;">
                <thead class="text-center fw-bold text-dark align-middle">
                    <tr>
                        <th rowspan="2" class="border-end bg-white">No</th>
                        <th rowspan="2" class="border-end bg-white text-primary">Aksi</th>
                        <th colspan="2" class="border-bottom bg-group-personal">1. IDENTITAS CABOR</th>
                        <th colspan="2" class="border-bottom bg-group-kontak text-dark">2. ORGANISASI INDUK (PB)</th>
                        <th colspan="2" class="border-bottom bg-group-ktp text-dark">3. DATA NOMOR & SPESIALISASI</th>
                        <th colspan="2" class="border-bottom bg-group-profesi text-dark">4. LAIN-LAIN</th>
                    </tr>
                    <tr>
                        <th class="bg-group-personal">Nama Cabor</th>
                        <th class="bg-group-personal">Email Resmi / Akun</th>
                        
                        <th class="bg-group-kontak">Nama Organisasi</th>
                        <th class="bg-group-kontak">Singkatan</th>
                        
                        <th class="bg-group-ktp">Nomor Tanding</th>
                        <th class="bg-group-ktp">Daftar Spesialisasi</th>
                        
                        <th class="bg-group-profesi">Status Verifikasi</th>
                        <th class="bg-group-profesi">Status Akun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cabors as $cabor)
                        @php
                            $kodeLogin = "63009" . str_pad($cabor->id, 3, "0", STR_PAD_LEFT);
                            $hasAccount = \App\Models\User::where('user_id', $kodeLogin)->exists();
                            
                            $totalRows = max(1, $cabor->nomors->count());
                            $isFirstRow = true;
                        @endphp
                        
                        @if($cabor->nomors->count() == 0)
                            <tr>
                                <td class="text-center border-end fw-bold text-muted bg-white">{{ ($cabors->currentPage()-1)*$cabors->perPage()+$loop->iteration }}</td>
                                <td class="text-center border-end bg-white">
                                    <a href="{{ route('admin.cabor.show', $cabor->id) }}" class="btn btn-sm btn-info text-white shadow-sm py-1 px-2" data-bs-toggle="tooltip" title="Lihat Profil">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                                
                                <td class="fw-bold bg-group-personal text-primary">{{ $cabor->nama_cabor }}</td>
                                <td class="bg-group-personal">{{ $cabor->email ?? '-' }}</td>
                                
                                <td class="bg-group-kontak">{{ $cabor->pengurusPb->nama_lengkap ?? '-' }}</td>
                                <td class="text-center bg-group-kontak fw-bold">{{ $cabor->pengurusPb->nama_singkat ?? '-' }}</td>
                                
                                <td class="text-center bg-group-ktp text-muted fst-italic" colspan="2">Belum ada Nomor & Spesialisasi</td>

                                <td class="text-center bg-group-profesi">
                                    @php $verifStatus = $cabor->status_verifikasi ?? 'pending'; @endphp
                                    @if($verifStatus == 'verified')
                                        <span class="badge bg-success rounded-pill"><i class="fa fa-check-circle me-1"></i> Valid</span>
                                    @elseif($verifStatus == 'rejected')
                                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times-circle me-1"></i> Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark rounded-pill"><i class="fa fa-clock me-1"></i> Pending</span>
                                    @endif
                                </td>
                                <td class="text-center bg-group-profesi">
                                    @if($hasAccount) 
                                        <span class="badge bg-success-gradient" style="font-size: 9.5px;"><i class="fas fa-check-circle me-1"></i>Aktif</span>
                                        <div class="mt-1 text-muted" style="font-size: 9px;">ID: {{ $kodeLogin }}</div>
                                    @else 
                                        <span class="badge bg-danger-gradient" style="font-size: 9.5px;"><i class="fas fa-times-circle me-1"></i>Tanpa Akun</span> 
                                    @endif
                                </td>
                            </tr>
                        @else
                            @foreach($cabor->nomors as $nomor)
                                <tr>
                                    @if($isFirstRow)
                                        <td class="text-center border-end fw-bold text-muted bg-white align-middle" rowspan="{{ $totalRows }}">{{ ($cabors->currentPage()-1)*$cabors->perPage()+$loop->parent->iteration }}</td>
                                        <td class="text-center border-end bg-white align-middle" rowspan="{{ $totalRows }}">
                                            <a href="{{ route('admin.cabor.show', $cabor->id) }}" class="btn btn-sm btn-info text-white shadow-sm py-1 px-2" data-bs-toggle="tooltip" title="Lihat Profil">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                        
                                        <td class="fw-bold bg-group-personal text-primary align-middle" rowspan="{{ $totalRows }}">{{ $cabor->nama_cabor }}</td>
                                        <td class="bg-group-personal align-middle" rowspan="{{ $totalRows }}">{{ $cabor->email ?? '-' }}</td>
                                        
                                        <td class="bg-group-kontak align-middle" rowspan="{{ $totalRows }}">{{ $cabor->pengurusPb->nama_lengkap ?? '-' }}</td>
                                        <td class="text-center bg-group-kontak fw-bold align-middle" rowspan="{{ $totalRows }}">{{ $cabor->pengurusPb->nama_singkat ?? '-' }}</td>
                                    @endif

                                    <td class="bg-group-ktp fw-bold align-top py-2">{{ $nomor->no_cabor }}</td>
                                    <td class="bg-group-ktp align-top py-2">
                                        @if($nomor->spesialis->count() > 0)
                                            @foreach($nomor->spesialis as $spesialis)
                                                <div>- {{ $spesialis->spesialis }}</div>
                                            @endforeach
                                        @else
                                            <span class="text-muted fst-italic">-</span>
                                        @endif
                                    </td>

                                    @if($isFirstRow)
                                        <td class="text-center bg-group-profesi align-middle" rowspan="{{ $totalRows }}">
                                            @php $verifStatus = $cabor->status_verifikasi ?? 'pending'; @endphp
                                            @if($verifStatus == 'verified')
                                                <span class="badge bg-success rounded-pill"><i class="fa fa-check-circle me-1"></i> Valid</span>
                                            @elseif($verifStatus == 'rejected')
                                                <span class="badge bg-danger rounded-pill"><i class="fa fa-times-circle me-1"></i> Ditolak</span>
                                            @else
                                                <span class="badge bg-warning text-dark rounded-pill"><i class="fa fa-clock me-1"></i> Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-center bg-group-profesi align-middle" rowspan="{{ $totalRows }}">
                                            @if($hasAccount) 
                                                <span class="badge bg-success-gradient" style="font-size: 9.5px;"><i class="fas fa-check-circle me-1"></i>Aktif</span>
                                                <div class="mt-1 text-muted" style="font-size: 9px;">ID: {{ $kodeLogin }}</div>
                                            @else 
                                                <span class="badge bg-danger-gradient" style="font-size: 9.5px;"><i class="fas fa-times-circle me-1"></i>Tanpa Akun</span> 
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                                @php $isFirstRow = false; @endphp
                            @endforeach
                        @endif
                        
                    @empty
                        <tr><td colspan="10" class="text-center p-5 text-muted bg-white">Belum ada data Cabang Olahraga yang sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 px-4 pb-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Menampilkan {{ $cabors->firstItem() ?? 0 }} - {{ $cabors->lastItem() ?? 0 }} dari {{ $cabors->total() }} baris</div>
            <div>{{ $cabors->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

<div class="modal fade" id="importModalCabor" tabindex="-1" aria-labelledby="importModalLabelCabor" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.laporan.cabor.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark" id="importModalLabelCabor">
                        <i class="fas fa-file-import me-2 text-primary"></i>Import Data Cabor
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    
                    <div class="alert alert-info border-0 shadow-sm small">
                        <i class="fas fa-info-circle me-1"></i> Pastikan urutan dan nama kolom pada file Excel yang Anda upload sama persis dengan template.
                    </div>
                    
                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="form-label fw-bold text-dark mb-1">1. Unduh Template</label>
                        <p class="small text-muted mb-2">Gunakan file ini sebagai format dasar pengisian data.</p>
                        <a href="{{ route('admin.laporan.cabor.template') }}" class="btn btn-success btn-sm shadow-sm">
                            <i class="fas fa-download me-1"></i> Download Template Excel
                        </a>
                    </div>
                    
                    <div class="mb-2">
                        <label for="file_excel" class="form-label fw-bold text-dark mb-1">2. Upload File Excel <span class="text-danger">*</span></label>
                        <p class="small text-muted mb-2">Pilih file berformat .xlsx atau .xls yang sudah diisi.</p>
                        <input class="form-control border-2" type="file" id="file_excel" name="file_excel" accept=".xlsx, .xls, .csv" required>
                    </div>

                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold shadow-sm">
                        <i class="fas fa-upload me-1"></i> Upload & Import Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function doExport(type) {
        const form = document.getElementById('form-filter-laporan');
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        
        params.append('export', type);
        
        window.location.href = "{{ route('admin.laporan.cabor') }}?" + params.toString();
    }
</script>