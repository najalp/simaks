{{-- resources/views/admin/laporan/atlet/_prestasi.blade.php --}}

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <form action="{{ route('admin.laporan.atlet') }}" method="GET" id="form-filter-prestasi" class="m-0">
        <input type="hidden" name="tab" value="prestasi"> {{-- Pastikan tetap di tab prestasi saat submit --}}
        
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
            
            <div class="d-flex align-items-center flex-grow-1" style="min-width: 200px;">
                <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">
                    <i class="fas fa-trophy me-2 text-warning"></i>Laporan Rekam Prestasi Atlet
                </h4>
            </div>

            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-end">
                
                <div class="input-group input-group-sm shadow-sm" style="width: 220px;">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fa fa-search text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" 
                           placeholder="Cari Nama Atlet/ID..." 
                           value="{{ request('search') }}">
                    @if(request('search'))
                        <a href="{{ route('admin.laporan.atlet', ['tab' => 'prestasi']) }}" class="input-group-text bg-light text-danger">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary btn-sm fw-bold shadow-sm d-none d-md-block">Cari</button>

                <div class="mx-1 border-start h-100" style="min-height: 25px;"></div>

                <button type="button" class="btn btn-info btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" data-bs-toggle="modal" data-bs-target="#importPrestasiModal" title="Import Data Prestasi Excel">
                    <i class="fas fa-file-import me-1"></i> Import
                </button>

                <button type="button" class="btn btn-success btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExportPrestasi('excel')" title="Export Prestasi ke Excel">
                    <i class="fas fa-file-excel"></i>
                </button>

                <button type="button" class="btn btn-danger btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExportPrestasi('pdf')" title="Export Prestasi ke PDF">
                    <i class="fas fa-file-pdf"></i>
                </button>

            </div>
        </div>
    </form>
    
    <div class="card-body px-3 pb-3">
        <div class="table-responsive" style="border: 1px solid #ebedf2; border-radius: 5px;">
            <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" style="font-size: 12px;">
                <thead class="bg-light text-center fw-bold text-dark align-middle">
                    <tr>
                        <th style="width: 3%;">No</th>
                        <th class="text-start" style="width: 20%;">Profil Atlet</th>
                        <th>Tahun</th>
                        <th class="text-start">Nama Event / Kejuaraan</th>
                        <th class="text-start">Tingkat Kejuaraan</th>
                        <th class="text-start">Tempat</th>
                        <th class="text-start">Cabor & Nomor Tanding</th>
                        <th>Prestasi / Medali</th>
                        <th class="text-start">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($atlets as $index => $atlet)
                        @php
                            $prestasis = \Illuminate\Support\Facades\DB::table('atlet_prestasis')
                                ->leftJoin('rekam_jejak_kejuaraan', 'atlet_prestasis.rekam_jejak_kejuaraan_id', '=', 'rekam_jejak_kejuaraan.id')
                                ->leftJoin('rekam_jejak_jenis', 'atlet_prestasis.rekam_jejak_kejuaraan_jenis_id', '=', 'rekam_jejak_jenis.id')
                                ->leftJoin('cabors', 'atlet_prestasis.cabor_id', '=', 'cabors.id')
                                ->leftJoin('cabor_nomors', 'atlet_prestasis.cabor_nomor_id', '=', 'cabor_nomors.id')
                                ->leftJoin('cabor_spesialis', 'atlet_prestasis.cabor_spesialis_id', '=', 'cabor_spesialis.id')
                                ->where('atlet_prestasis.atlet_id', $atlet->id)
                                ->select(
                                    'atlet_prestasis.*', 
                                    'rekam_jejak_kejuaraan.nama_kejuaraan', 
                                    'rekam_jejak_jenis.nama_jenis', 
                                    'cabors.nama_cabor', 
                                    'cabor_nomors.no_cabor', 
                                    'cabor_spesialis.spesialis as nama_spesialis'
                                )
                                ->orderBy('atlet_prestasis.tahun', 'desc')
                                ->get();
                                
                            $rowspan = $prestasis->count() > 0 ? $prestasis->count() : 1;
                        @endphp

                        @if($prestasis->count() == 0)
                            <tr>
                                <td class="text-center fw-bold text-muted align-middle bg-white">{{ ($atlets->currentPage()-1)*$atlets->perPage()+$loop->iteration }}</td>
                                <td class="align-middle bg-white">
                                    <div class="fw-bold text-dark" style="font-size: 13px;">{{ $atlet->nama_lengkap }}</div>
                                    <div class="small text-muted">{{ $atlet->kode_atlet ?? '-' }}</div>
                                </td>
                                <td colspan="7" class="text-center text-muted fst-italic align-middle bg-light">
                                    Belum ada rekam prestasi yang diinputkan.
                                </td>
                            </tr>
                        @else
                            @foreach($prestasis as $pIndex => $p)
                                @php
                                    $badgeStyle = 'bg-secondary'; // Default abu-abu
                                    $teks = strtolower($p->prestasi);
                                    if (str_contains($teks, 'emas') || str_contains($teks, '1')) { $badgeStyle = 'bg-warning text-dark'; }
                                    elseif (str_contains($teks, 'perak') || str_contains($teks, '2')) { $badgeStyle = 'bg-light text-dark border'; }
                                    elseif (str_contains($teks, 'perunggu') || str_contains($teks, '3')) { $badgeStyle = 'bg-danger text-white'; }
                                @endphp
                                
                                <tr>
                                    @if($pIndex == 0)
                                        <td rowspan="{{ $rowspan }}" class="text-center fw-bold text-muted align-middle" style="background-color: #fff;">
                                            {{ ($atlets->currentPage()-1)*$atlets->perPage()+$loop->parent->iteration }}
                                        </td>
                                        <td rowspan="{{ $rowspan }}" class="align-middle" style="background-color: #fff;">
                                            <div class="fw-bold text-dark" style="font-size: 13px;">{{ $atlet->nama_lengkap }}</div>
                                            <div class="small text-muted">{{ $atlet->kode_atlet ?? '-' }}</div>
                                        </td>
                                    @endif

                                    <td class="text-center fw-bold">{{ $p->tahun }}</td>
                                    <td><div class="fw-bold text-primary">{{ $p->event }}</div></td>
                                    <td>
                                        <div>{{ $p->nama_kejuaraan ?? '-' }}</div>
                                        <div class="small text-muted fst-italic">{{ $p->nama_jenis ?? '-' }}</div>
                                    </td>
                                    <td>{{ $p->tempat ?? '-' }}</td>
                                    <td>
                                        <div><span class="badge bg-primary">{{ $p->nama_cabor ?? 'Umum' }}</span></div>
                                        <div class="small text-muted mt-1">{{ collect([$p->no_cabor, $p->nama_spesialis])->filter()->implode(' / ') }}</div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $badgeStyle }} shadow-sm p-2" style="font-size: 11px;">{{ $p->prestasi }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted text-wrap" style="min-width: 150px; display: inline-block;">{{ $p->catatan ?? '-' }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        @endif

                    @empty
                        <tr>
                            <td colspan="9" class="text-center p-5 text-muted bg-white">
                                <div class="mb-3"><i class="fas fa-folder-open fa-3x opacity-25"></i></div>
                                <h6 class="fw-bold">Belum ada rekam prestasi ditemukan</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Menampilkan {{ $atlets->firstItem() ?? 0 }} - {{ $atlets->lastItem() ?? 0 }} dari {{ $atlets->total() }} Atlet terfilter</div>
            <div>{{ $atlets->appends(['tab' => 'prestasi', 'search' => request('search')])->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

<div class="modal fade" id="importPrestasiModal" tabindex="-1" aria-labelledby="importPrestasiModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.atlet.prestasi.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark" id="importPrestasiModalLabel">
                        <i class="fas fa-file-import me-2 text-primary"></i>Import Data Prestasi Atlet
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    
                    <div class="alert alert-info border-0 shadow-sm small">
                        <i class="fas fa-info-circle me-1"></i> Sistem akan mencocokkan data berdasarkan <b>NIK</b> atau <b>Kode Atlet</b>. Pastikan data tersebut valid.
                    </div>
                    
                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="form-label fw-bold text-dark mb-1">1. Unduh Template</label>
                        <p class="small text-muted mb-2">Gunakan file ini sebagai format dasar pengisian data.</p>
                        <a href="{{ route('admin.atlet.prestasi.template') }}" class="btn btn-success btn-sm shadow-sm">
                            <i class="fas fa-download me-1"></i> Download Template Excel
                        </a>
                    </div>
                    
                    <div class="mb-2">
                        <label for="file_excel_prestasi" class="form-label fw-bold text-dark mb-1">2. Upload File Excel <span class="text-danger">*</span></label>
                        <p class="small text-muted mb-2">Pilih file berformat .xlsx atau .xls yang sudah diisi.</p>
                        <input class="form-control border-2" type="file" id="file_excel_prestasi" name="file_excel_prestasi" accept=".xlsx, .xls, .csv" required>
                    </div>

                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white btn-sm fw-bold shadow-sm">
                        <i class="fas fa-upload me-1"></i> Upload & Import Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function doExportPrestasi(type) {
        const form = document.getElementById('form-filter-prestasi');
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        
        params.append('export_prestasi', type); 
        params.append('tab', 'prestasi'); 
        
        window.location.href = "{{ route('admin.laporan.atlet') }}?" + params.toString();
    }
</script>