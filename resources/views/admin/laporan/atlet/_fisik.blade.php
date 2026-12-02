{{-- resources/views/admin/laporan/atlet/_fisik.blade.php --}}

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <form action="{{ route('admin.laporan.atlet') }}" method="GET" id="form-filter-fisik" class="m-0">
        <input type="hidden" name="tab" value="fisik">
        
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center flex-grow-1" style="min-width: 200px;">
                <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">
                    <i class="fas fa-heartbeat me-2 text-danger"></i>Laporan Tes Fisik Umum Atlet
                </h4>
            </div>

            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-end">
                
                @php
                    $tahunList = \Illuminate\Support\Facades\DB::table('atlet_tes_periode_fisik_umum')
                                ->selectRaw('YEAR(tanggal_tes) as tahun')
                                ->distinct()
                                ->orderBy('tahun', 'desc')
                                ->pluck('tahun');
                @endphp
                <select name="tahun_fisik" class="form-select form-select-sm shadow-sm" style="width: 120px;" onchange="document.getElementById('form-filter-fisik').submit();">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunList as $thn)
                        <option value="{{ $thn }}" {{ request('tahun_fisik') == $thn ? 'selected' : '' }}>Tahun {{ $thn }}</option>
                    @endforeach
                </select>

                <div class="input-group input-group-sm shadow-sm" style="width: 220px;">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fa fa-search text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" 
                           placeholder="Cari Nama Atlet/ID..." 
                           value="{{ request('search') }}">
                    @if(request('search'))
                        <a href="{{ route('admin.laporan.atlet', ['tab' => 'fisik', 'tahun_fisik' => request('tahun_fisik')]) }}" class="input-group-text bg-light text-danger">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary btn-sm fw-bold shadow-sm d-none d-md-block">Cari</button>

                <div class="mx-1 border-start h-100" style="min-height: 25px;"></div>

                <button type="button" class="btn btn-success btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExportFisik('excel')" title="Export Fisik ke Excel">
                    <i class="fas fa-file-excel"></i>
                </button>

                <button type="button" class="btn btn-danger btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExportFisik('pdf')" title="Export Fisik ke PDF">
                    <i class="fas fa-file-pdf"></i>
                </button>

            </div>
        </div>
    </form>
    
    @php
        $atletIds = $atlets->pluck('id')->toArray();
        
        $queryItemIds = \Illuminate\Support\Facades\DB::table('atlet_tes_fisik_umum_nilai')
                    ->join('atlet_tes_periode_fisik_umum', 'atlet_tes_fisik_umum_nilai.periode_id', '=', 'atlet_tes_periode_fisik_umum.id')
                    ->whereIn('atlet_tes_fisik_umum_nilai.atlet_id', $atletIds);
        
        if (request('tahun_fisik')) {
            $queryItemIds->whereYear('atlet_tes_periode_fisik_umum.tanggal_tes', request('tahun_fisik'));
        }

        $itemIds = $queryItemIds->pluck('atlet_tes_fisik_umum_nilai.item_id')->unique()->toArray();
                    
        $masterItems = \Illuminate\Support\Facades\DB::table('tes_fisik_umum_item')
                        ->whereIn('id', $itemIds)
                        ->orderBy('id', 'asc') 
                        ->get();
    @endphp

    <div class="card-body px-3 pb-3">
        <div class="table-responsive" style="border: 1px solid #ebedf2; border-radius: 5px;">
            <table class="table table-bordered table-striped table-hover align-middle mb-0 text-nowrap" style="font-size: 12px;">
                <thead class="bg-light text-center fw-bold text-dark align-middle">
                    <tr>
                        <th rowspan="2" style="width: 3%;" class="border-bottom-0">No</th>
                        <th rowspan="2" class="text-start border-bottom-0">Profil Atlet</th>
                        <th rowspan="2" class="text-start border-bottom-0">Cabor / Spesialisasi</th>
                        <th rowspan="2" class="border-bottom-0">Tanggal Tes</th>
                        
                        @if($masterItems->count() > 0)
                            <th colspan="{{ $masterItems->count() }}" class="border-bottom">Detail Hasil Tes Fisik (Nilai)</th>
                        @else
                            <th rowspan="2" class="border-bottom-0">Detail Hasil Tes Fisik (Nilai)</th>
                        @endif
                        
                        <th rowspan="2" class="border-bottom-0">Dokumen Lampiran</th>
                    </tr>
                    
                    <tr>
                        @if($masterItems->count() > 0)
                            @foreach($masterItems as $item)
                                <th class="border-top-0" style="min-width: 80px; font-size: 11px;">
                                    {{ $item->nama_item }}
                                </th>
                            @endforeach
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $globalNo = ($atlets->currentPage() - 1) * $atlets->perPage() + 1; 
                    @endphp

                    @forelse ($atlets as $atlet)
                        @php
                            $queryPeriode = \Illuminate\Support\Facades\DB::table('atlet_tes_periode_fisik_umum')
                                        ->where('atlet_id', $atlet->id);
                                        
                            if (request('tahun_fisik')) {
                                $queryPeriode->whereYear('tanggal_tes', request('tahun_fisik'));
                            }

                            $periode = $queryPeriode->orderBy('tanggal_tes', 'desc')->first();

                            $nilaiAtlet = [];
                            $dokumens = collect();

                            if ($periode) {
                                $records = \Illuminate\Support\Facades\DB::table('atlet_tes_fisik_umum_nilai')
                                            ->where('periode_id', $periode->id)
                                            ->get();
                                
                                foreach($records as $rec) {
                                    $nilaiAtlet[$rec->item_id] = $rec->nilai;
                                }

                                $dokumens = \Illuminate\Support\Facades\DB::table('atlet_tes_dokumen_fisik_umum')
                                            ->where('periode_id', $periode->id)
                                            ->get();
                            }
                        @endphp

                        <tr>
                            <td class="text-center text-muted">{{ $globalNo++ }}</td>
                            
                            <td>
                                <div class="fw-bold text-dark">{{ $atlet->nama_lengkap }}</div>
                                <div class="text-muted" style="font-size: 11px;">{{ $atlet->kode_atlet ?? '-' }}</div>
                            </td>
                            
                            <td>
                                @if($atlet->cabors && $atlet->cabors->count() > 0)
                                    @foreach($atlet->cabors as $cabor)
                                        <div><span class="text-primary fw-bold">{{ $cabor->nama_cabor }}</span></div>
                                    @endforeach
                                @else
                                    <span class="text-muted">-</span>
                                @endif

                                @if($atlet->spesialisasis && $atlet->spesialisasis->count() > 0)
                                    <div class="text-muted mt-1" style="font-size: 11px;">
                                        {{ $atlet->spesialisasis->pluck('spesialis')->implode(' / ') }}
                                    </div>
                                @endif
                            </td>
                            
                            <td class="text-center fw-bold">
                                {{ $periode ? \Carbon\Carbon::parse($periode->tanggal_tes)->translatedFormat('d M Y') : '-' }}
                            </td>
                            
                            @if($masterItems->count() > 0)
                                @foreach($masterItems as $item)
                                    <td class="text-center align-middle">
                                        @if(isset($nilaiAtlet[$item->id]))
                                            <span class="fw-bold">{{ $nilaiAtlet[$item->id] }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                @endforeach
                            @else
                                <td class="text-center text-muted fst-italic">Belum ada data</td>
                            @endif

                            <td class="align-middle">
                                @if($dokumens->count() > 0)
                                    <div class="d-flex flex-column gap-1">
                                        @foreach($dokumens as $doc)
                                            <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="btn btn-xs btn-outline-info text-start text-truncate" style="max-width: 150px;" title="{{ $doc->nama_file }}">
                                                <i class="fas fa-file-alt me-1"></i> File
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted text-center d-block">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 5 + $masterItems->count() }}" class="text-center p-5 text-muted bg-white">
                                <div class="mb-3"><i class="fas fa-folder-open fa-3x opacity-25"></i></div>
                                <h6 class="fw-bold">Pencarian tidak ditemukan / Belum ada data tes</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Menampilkan {{ $atlets->firstItem() ?? 0 }} - {{ $atlets->lastItem() ?? 0 }} dari {{ $atlets->total() }} atlet</div>
            <div>{{ $atlets->appends(['tab' => 'fisik', 'search' => request('search'), 'tahun_fisik' => request('tahun_fisik')])->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

<script>
    function doExportFisik(type) {
        const form = document.getElementById('form-filter-fisik');
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        
        params.append('export_fisik', type); 
        params.append('tab', 'fisik'); 
        
        window.location.href = "{{ route('admin.laporan.atlet') }}?" + params.toString();
    }
</script>