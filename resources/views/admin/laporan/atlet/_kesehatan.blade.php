{{-- resources/views/admin/laporan/atlet/_kesehatan.blade.php --}}

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <form action="{{ route('admin.laporan.atlet') }}" method="GET" id="form-filter-kesehatan" class="m-0">
        <input type="hidden" name="tab" value="kesehatan">
        
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center flex-grow-1" style="min-width: 200px;">
                <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">
                    <i class="fas fa-stethoscope me-2 text-danger"></i>Laporan Hasil Tes Kesehatan Atlet
                </h4>
            </div>

            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-end">
                
                @php
                    $tahunList = \Illuminate\Support\Facades\DB::table('atlet_tes_kesehatan')
                                ->selectRaw('YEAR(tanggal_tes) as tahun')
                                ->distinct()
                                ->orderBy('tahun', 'desc')
                                ->pluck('tahun');
                @endphp
                <select name="tahun_kesehatan" class="form-select form-select-sm shadow-sm" style="width: 120px;" onchange="document.getElementById('form-filter-kesehatan').submit();">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunList as $thn)
                        <option value="{{ $thn }}" {{ request('tahun_kesehatan') == $thn ? 'selected' : '' }}>Tahun {{ $thn }}</option>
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
                        <a href="{{ route('admin.laporan.atlet', ['tab' => 'kesehatan', 'tahun_kesehatan' => request('tahun_kesehatan')]) }}" class="input-group-text bg-light text-danger">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary btn-sm fw-bold shadow-sm d-none d-md-block">Cari</button>

                <div class="mx-1 border-start h-100" style="min-height: 25px;"></div>

                <button type="button" class="btn btn-success btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExportKesehatan('excel')" title="Export Kesehatan ke Excel">
                    <i class="fas fa-file-excel"></i>
                </button>

                <button type="button" class="btn btn-danger btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExportKesehatan('pdf')" title="Export Kesehatan ke PDF">
                    <i class="fas fa-file-pdf"></i>
                </button>

            </div>
        </div>
    </form>
    
    @php
        $atletIds = $atlets->pluck('id')->toArray();
        
        $queryItemIds = \Illuminate\Support\Facades\DB::table('atlet_tes_kesehatan_detail')
                    ->join('atlet_tes_kesehatan', 'atlet_tes_kesehatan_detail.atlet_tes_kesehatan_id', '=', 'atlet_tes_kesehatan.id')
                    ->whereIn('atlet_tes_kesehatan.atlet_id', $atletIds);
        
        if (request('tahun_kesehatan')) {
            $queryItemIds->whereYear('atlet_tes_kesehatan.tanggal_tes', request('tahun_kesehatan'));
        }

        $itemIds = $queryItemIds->pluck('atlet_tes_kesehatan_detail.tes_kesehatan_item_id')->unique()->toArray();
                    
        $masterItems = \Illuminate\Support\Facades\DB::table('tes_kesehatan_item')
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
                        <th rowspan="2" class="border-bottom-0">Tanggal Tes</th>
                        <th rowspan="2" class="text-start border-bottom-0">Rekomendasi</th>
                        
                        @if($masterItems->count() > 0)
                            <th colspan="{{ $masterItems->count() }}" class="border-bottom">Detail Hasil Pemeriksaan</th>
                        @else
                            <th rowspan="2" class="border-bottom-0">Detail Hasil Pemeriksaan</th>
                        @endif
                        
                        <th rowspan="2" class="text-start border-bottom-0">Anjuran / Keterangan</th>
                        <th rowspan="2" class="text-start border-bottom-0">Nama Pemeriksa</th>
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
                            $queryPeriode = \Illuminate\Support\Facades\DB::table('atlet_tes_kesehatan')
                                        ->where('atlet_id', $atlet->id);
                                        
                            if (request('tahun_kesehatan')) {
                                $queryPeriode->whereYear('tanggal_tes', request('tahun_kesehatan'));
                            }

                            $periode = $queryPeriode->orderBy('tanggal_tes', 'desc')->first();

                            $nilaiAtlet = [];

                            if ($periode) {
                                $records = \Illuminate\Support\Facades\DB::table('atlet_tes_kesehatan_detail')
                                            ->where('atlet_tes_kesehatan_id', $periode->id)
                                            ->get();
                                
                                // Petakan nilai berdasarkan tes_kesehatan_item_id
                                foreach($records as $rec) {
                                    $nilaiAtlet[$rec->tes_kesehatan_item_id] = [
                                        'hasil' => $rec->hasil,
                                        'catatan' => $rec->catatan
                                    ];
                                }
                            }
                        @endphp

                        <tr>
                            <td class="text-center text-muted">{{ $globalNo++ }}</td>
                            
                            <td>
                                <div class="fw-bold text-dark">{{ $atlet->nama_lengkap }}</div>
                                <div class="text-muted" style="font-size: 11px;">{{ $atlet->kode_atlet ?? '-' }}</div>
                            </td>
                            
                            <td class="text-center fw-bold">
                                {{ $periode ? \Carbon\Carbon::parse($periode->tanggal_tes)->translatedFormat('d M Y') : '-' }}
                            </td>

                            <td class="text-start">
                                @if($periode)
                                    @php
                                        $rekStyle = 'bg-secondary';
                                        $rek = strtolower($periode->rekomendasi);
                                        if (str_contains($rek, 'sehat dengan catatan')) { $rekStyle = 'bg-warning text-dark'; }
                                        elseif (str_contains($rek, 'sehat')) { $rekStyle = 'bg-success'; }
                                        elseif (str_contains($rek, 'tidak sehat')) { $rekStyle = 'bg-danger'; }
                                    @endphp
                                    <span class="badge {{ $rekStyle }} shadow-sm">{{ $periode->rekomendasi }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            
                            @if($masterItems->count() > 0)
                                @foreach($masterItems as $item)
                                    <td class="text-center align-middle">
                                        @if(isset($nilaiAtlet[$item->id]))
                                            <div class="fw-bold">{{ $nilaiAtlet[$item->id]['hasil'] ?: '-' }}</div>
                                            @if($nilaiAtlet[$item->id]['catatan'])
                                                <div class="small text-danger fst-italic" style="font-size: 10px;">({{ $nilaiAtlet[$item->id]['catatan'] }})</div>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                @endforeach
                            @else
                                <td class="text-center text-muted fst-italic">Belum ada data</td>
                            @endif

                            <td class="text-wrap" style="min-width: 200px; font-size: 11px;">
                                @if($periode)
                                    @if($periode->anjuran) <strong>Anjuran:</strong> {{ $periode->anjuran }} <br> @endif
                                    @if($periode->catatan) <span class="text-muted fst-italic">Catatan: {{ $periode->catatan }}</span> @endif
                                @else
                                    -
                                @endif
                            </td>

                            <td class="text-start text-primary fw-bold">
                                {{ $periode->pemeriksa ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 6 + $masterItems->count() }}" class="text-center p-5 text-muted bg-white">
                                <div class="mb-3"><i class="fas fa-folder-open fa-3x opacity-25"></i></div>
                                <h6 class="fw-bold">Pencarian tidak ditemukan / Belum ada data atlet</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Menampilkan {{ $atlets->firstItem() ?? 0 }} - {{ $atlets->lastItem() ?? 0 }} dari {{ $atlets->total() }} atlet</div>
            <div>{{ $atlets->appends(['tab' => 'kesehatan', 'search' => request('search'), 'tahun_kesehatan' => request('tahun_kesehatan')])->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

<script>
    function doExportKesehatan(type) {
        const form = document.getElementById('form-filter-kesehatan');
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        
        params.append('export_kesehatan', type); 
        params.append('tab', 'kesehatan'); 
        
        window.location.href = "{{ route('admin.laporan.atlet') }}?" + params.toString();
    }
</script>