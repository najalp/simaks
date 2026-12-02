{{-- resources/views/admin/laporan/atlet/_psikologi.blade.php --}}

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <form action="{{ route('admin.laporan.atlet') }}" method="GET" id="form-filter-psikologi" class="m-0">
        <input type="hidden" name="tab" value="psikologi">
        
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center flex-grow-1" style="min-width: 200px;">
                <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">
                    <i class="fas fa-brain me-2 text-info"></i>Laporan Hasil Tes Psikologi Atlet
                </h4>
            </div>

            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-end">
                
                @php
                    $tahunList = \Illuminate\Support\Facades\DB::table('atlet_tes_psikologi')
                                ->selectRaw('YEAR(tanggal_tes) as tahun')
                                ->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
                @endphp
                <select name="tahun_psikologi" class="form-select form-select-sm shadow-sm" style="width: 120px;" onchange="document.getElementById('form-filter-psikologi').submit();">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunList as $thn)
                        <option value="{{ $thn }}" {{ request('tahun_psikologi') == $thn ? 'selected' : '' }}>Tahun {{ $thn }}</option>
                    @endforeach
                </select>

                <div class="input-group input-group-sm shadow-sm" style="width: 220px;">
                    <span class="input-group-text bg-light border-end-0"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" placeholder="Cari Nama Atlet/ID..." value="{{ request('search') }}">
                    @if(request('search'))
                        <a href="{{ route('admin.laporan.atlet', ['tab' => 'psikologi', 'tahun_psikologi' => request('tahun_psikologi')]) }}" class="input-group-text bg-light text-danger"><i class="fas fa-times"></i></a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary btn-sm fw-bold shadow-sm d-none d-md-block">Cari</button>
                <div class="mx-1 border-start h-100" style="min-height: 25px;"></div>

                <button type="button" class="btn btn-success btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExportPsikologi('excel')" title="Export ke Excel">
                    <i class="fas fa-file-excel"></i>
                </button>
                <button type="button" class="btn btn-danger btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExportPsikologi('pdf')" title="Export ke PDF">
                    <i class="fas fa-file-pdf"></i>
                </button>
            </div>
        </div>
    </form>
    
    @php
        $atletIds = $atlets->pluck('id')->toArray();
        $queryItemIds = \Illuminate\Support\Facades\DB::table('atlet_tes_psikologi_detail')
                    ->join('atlet_tes_psikologi', 'atlet_tes_psikologi_detail.atlet_tes_psikologi_id', '=', 'atlet_tes_psikologi.id')
                    ->whereIn('atlet_tes_psikologi.atlet_id', $atletIds);
        
        if (request('tahun_psikologi')) {
            $queryItemIds->whereYear('atlet_tes_psikologi.tanggal_tes', request('tahun_psikologi'));
        }

        $itemIds = $queryItemIds->pluck('atlet_tes_psikologi_detail.tes_psikologi_item_id')->unique()->toArray();
        $masterItems = \Illuminate\Support\Facades\DB::table('tes_psikologi_item')->whereIn('id', $itemIds)->orderBy('id', 'asc')->get();

        // FUNGSI HELPER UNTUK KONVERSI NILAI PSIKOLOGI
        if (!function_exists('getLabelPsikologi')) {
            function getLabelPsikologi($skor) {
                switch($skor) {
                    case 1: return 'Kurang';
                    case 2: return 'Cukup';
                    case 3: return 'Cukup Baik';
                    case 4: return 'Baik';
                    default: return '-';
                }
            }
        }
    @endphp

    <div class="card-body px-3 pb-3">
        <div class="table-responsive" style="border: 1px solid #ebedf2; border-radius: 5px;">
            <table class="table table-bordered table-striped table-hover align-middle mb-0 text-nowrap" style="font-size: 12px;">
                <thead class="bg-light text-center fw-bold text-dark align-middle">
                    <tr>
                        <th rowspan="2" style="width: 3%;" class="border-bottom-0">No</th>
                        <th rowspan="2" class="text-start border-bottom-0">Profil Atlet</th>
                        <th rowspan="2" class="border-bottom-0">Skor & Info Tes</th>
                        <th rowspan="2" class="border-bottom-0">Rekomendasi</th>
                        
                        @if($masterItems->count() > 0)
                            <th colspan="{{ $masterItems->count() }}" class="border-bottom">Detail Item Psikologi</th>
                        @else
                            <th rowspan="2" class="border-bottom-0">Detail Item Psikologi</th>
                        @endif
                        
                        <th rowspan="2" class="text-start border-bottom-0" style="min-width: 250px;">Evaluasi Psikolog</th>
                    </tr>
                    <tr>
                        @if($masterItems->count() > 0)
                            @foreach($masterItems as $item)
                                <th class="border-top-0" style="min-width: 80px; font-size: 10px;">{{ $item->nama_item }}</th>
                            @endforeach
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php $globalNo = ($atlets->currentPage() - 1) * $atlets->perPage() + 1; @endphp

                    @forelse ($atlets as $atlet)
                        @php
                            $queryPeriode = \Illuminate\Support\Facades\DB::table('atlet_tes_psikologi')->where('atlet_id', $atlet->id);
                            if (request('tahun_psikologi')) { $queryPeriode->whereYear('tanggal_tes', request('tahun_psikologi')); }
                            $periode = $queryPeriode->orderBy('tanggal_tes', 'desc')->first();

                            $nilaiAtlet = [];
                            if ($periode) {
                                $records = \Illuminate\Support\Facades\DB::table('atlet_tes_psikologi_detail')->where('atlet_tes_psikologi_id', $periode->id)->get();
                                foreach($records as $rec) {
                                    $nilaiAtlet[$rec->tes_psikologi_item_id] = [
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
                                <div class="text-muted" style="font-size: 10px;">{{ $atlet->cabors ? $atlet->cabors->pluck('nama_cabor')->implode(', ') : '-' }}</div>
                            </td>
                            
                            <td class="text-center">
                                @if($periode)
                                    <div>{{ \Carbon\Carbon::parse($periode->tanggal_tes)->translatedFormat('d M Y') }}</div>
                                    <div class="fw-bold text-primary mt-1" style="font-size: 13px;">Skor: {{ floatval($periode->total_skor) }} ({{ floatval($periode->persentase) }}%)</div>
                                    <div class="text-muted" style="font-size: 10px;">Oleh: {{ $periode->pemeriksa ?? '-' }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($periode)
                                    @php
                                        $rekStyle = 'bg-secondary';
                                        $rek = strtolower($periode->rekomendasi);
                                        if (str_contains($rek, 'tidak optimal')) { $rekStyle = 'bg-danger'; }
                                        elseif (str_contains($rek, 'optimal')) { $rekStyle = 'bg-success'; }
                                        elseif (str_contains($rek, 'pengembangan') || str_contains($rek, 'cukup')) { $rekStyle = 'bg-warning text-dark'; }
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
                                            @php $label = getLabelPsikologi($nilaiAtlet[$item->id]['hasil']); @endphp
                                            
                                            <div class="fw-bold text-dark">{{ $label }}</div>
                                            <div class="text-muted" style="font-size: 9px;">({{ $nilaiAtlet[$item->id]['hasil'] ?? 0 }})</div>
                                            
                                            @if($nilaiAtlet[$item->id]['catatan'])
                                                <div class="small text-danger fst-italic mt-1" style="font-size: 9px;">* {{ $nilaiAtlet[$item->id]['catatan'] }}</div>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                @endforeach
                            @else
                                <td class="text-center text-muted fst-italic">-</td>
                            @endif

                            <td class="text-wrap" style="font-size: 11px;">
                                @if($periode)
                                    <ul class="list-unstyled mb-0">
                                        @if($periode->kelebihan) <li class="mb-1"><b class="text-success"><i class="fas fa-plus-circle me-1"></i>Kelebihan:</b> {{ $periode->kelebihan }}</li> @endif
                                        @if($periode->kekurangan) <li class="mb-1"><b class="text-danger"><i class="fas fa-minus-circle me-1"></i>Kekurangan:</b> {{ $periode->kekurangan }}</li> @endif
                                        @if($periode->saran_pengembangan) <li><b class="text-info"><i class="fas fa-lightbulb me-1"></i>Saran:</b> {{ $periode->saran_pengembangan }}</li> @endif
                                    </ul>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 5 + $masterItems->count() }}" class="text-center p-5 text-muted bg-white">
                                <div class="mb-3"><i class="fas fa-folder-open fa-3x opacity-25"></i></div>
                                <h6 class="fw-bold">Belum ada data atlet</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Menampilkan {{ $atlets->firstItem() ?? 0 }} - {{ $atlets->lastItem() ?? 0 }} dari {{ $atlets->total() }} atlet</div>
            <div>{{ $atlets->appends(['tab' => 'psikologi', 'search' => request('search'), 'tahun_psikologi' => request('tahun_psikologi')])->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

<script>
    function doExportPsikologi(type) {
        const form = document.getElementById('form-filter-psikologi');
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        params.append('export_psikologi', type); 
        params.append('tab', 'psikologi'); 
        window.location.href = "{{ route('admin.laporan.atlet') }}?" + params.toString();
    }
</script>