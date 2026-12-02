{{-- resources/views/admin/laporan/atlet/_keterampilan.blade.php --}}

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <form action="{{ route('admin.laporan.atlet') }}" method="GET" id="form-filter-keterampilan" class="m-0">
        <input type="hidden" name="tab" value="keterampilan">
        
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center flex-grow-1" style="min-width: 200px;">
                <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">
                    <i class="fas fa-bullseye me-2 text-warning"></i>Laporan Tes Keterampilan Cabor
                </h4>
            </div>

            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-end">
                
                <select name="cabor_id" class="form-select form-select-sm shadow-sm" style="width: 150px;" onchange="document.getElementById('form-filter-keterampilan').submit();">
                    <option value="">Semua Cabor</option>
                    @foreach($cabors as $c)
                        <option value="{{ $c->id }}" {{ request('cabor_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->nama_cabor }}
                        </option>
                    @endforeach
                </select>

                @php
                    $tahunListKet = \Illuminate\Support\Facades\DB::table('atlet_keterampilan_periode')
                                ->selectRaw('YEAR(tanggal_tes) as tahun')
                                ->distinct()
                                ->orderBy('tahun', 'desc')
                                ->pluck('tahun');
                @endphp
                <select name="tahun_keterampilan" class="form-select form-select-sm shadow-sm" style="width: 120px;" onchange="document.getElementById('form-filter-keterampilan').submit();">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunListKet as $thn)
                        <option value="{{ $thn }}" {{ request('tahun_keterampilan') == $thn ? 'selected' : '' }}>Tahun {{ $thn }}</option>
                    @endforeach
                </select>

                <div class="input-group input-group-sm shadow-sm" style="width: 220px;">
                    <span class="input-group-text bg-light border-end-0"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" placeholder="Cari Nama Atlet/ID..." value="{{ request('search') }}">
                    @if(request('search'))
                        <a href="{{ route('admin.laporan.atlet', ['tab' => 'keterampilan', 'tahun_keterampilan' => request('tahun_keterampilan'), 'cabor_id' => request('cabor_id')]) }}" class="input-group-text bg-light text-danger" title="Reset Pencarian">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary btn-sm fw-bold shadow-sm d-none d-md-block">Cari</button>

                <div class="mx-1 border-start h-100" style="min-height: 25px;"></div>

                <button type="button" class="btn btn-success btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExportKeterampilan('excel')" title="Export ke Excel">
                    <i class="fas fa-file-excel"></i>
                </button>
                <button type="button" class="btn btn-danger btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExportKeterampilan('pdf')" title="Export ke PDF">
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
                        <th rowspan="2" style="width: 3%;">No</th>
                        <th rowspan="2" class="text-start">Profil Atlet</th>
                        <th rowspan="2" class="text-start">Cabor / Spesialisasi</th>
                        <th rowspan="2">Tanggal Tes</th>
                        <th colspan="3">Detail Hasil Tes Keterampilan</th>
                        <th rowspan="2">Dokumen Lampiran</th>
                    </tr>
                    <tr>
                        <th>Item Keterampilan</th>
                        <th>Nilai</th>
                        <th>Satuan</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @php $globalNo = ($atlets->currentPage() - 1) * $atlets->perPage() + 1; @endphp

                    @forelse ($atlets as $atlet)
                        @php
                            $queryPeriode = \Illuminate\Support\Facades\DB::table('atlet_keterampilan_periode')->where('atlet_id', $atlet->id);
                            if (request('tahun_keterampilan')) {
                                $queryPeriode->whereYear('tanggal_tes', request('tahun_keterampilan'));
                            }
                            $periode = $queryPeriode->orderBy('tanggal_tes', 'desc')->first();

                            $hasilTes = collect();
                            $dokumens = collect();

                            if ($periode) {
                                $hasilTes = \Illuminate\Support\Facades\DB::table('atlet_hasil_keterampilan')
                                    ->join('tes_keterampilan', 'atlet_hasil_keterampilan.item_id', '=', 'tes_keterampilan.id')
                                    ->where('atlet_hasil_keterampilan.periode_id', $periode->id)
                                    ->select('tes_keterampilan.nama_keterampilan', 'tes_keterampilan.satuan', 'atlet_hasil_keterampilan.nilai')
                                    ->get();

                                $dokumens = \Illuminate\Support\Facades\DB::table('atlet_keterampilan_dokumen')->where('periode_id', $periode->id)->get();
                            }

                            $rowCount = $hasilTes->count() > 0 ? $hasilTes->count() : 1;
                        @endphp

                        <tr>
                            <td class="text-center text-muted" rowspan="{{ $rowCount }}">{{ $globalNo++ }}</td>
                            
                            <td rowspan="{{ $rowCount }}">
                                <div class="fw-bold text-dark">{{ $atlet->nama_lengkap }}</div>
                                <div class="text-muted" style="font-size: 11px;">{{ $atlet->kode_atlet ?? '-' }}</div>
                            </td>
                            
                            <td rowspan="{{ $rowCount }}">
                                @if($atlet->cabors && $atlet->cabors->count() > 0)
                                    <div><span class="text-primary fw-bold">{{ $atlet->cabors->pluck('nama_cabor')->implode(', ') }}</span></div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif

                                @if($atlet->spesialisasis && $atlet->spesialisasis->count() > 0)
                                    <div class="text-muted mt-1" style="font-size: 11px;">
                                        {{ $atlet->spesialisasis->pluck('spesialis')->implode(' / ') }}
                                    </div>
                                @endif
                            </td>
                            
                            <td class="text-center fw-bold" rowspan="{{ $rowCount }}">
                                {{ $periode ? \Carbon\Carbon::parse($periode->tanggal_tes)->translatedFormat('d M Y') : '-' }}
                            </td>
                            
                            @if($hasilTes->count() > 0)
                                <td>{{ $hasilTes[0]->nama_keterampilan }}</td>
                                <td class="text-center fw-bold">{{ $hasilTes[0]->nilai }}</td>
                                <td class="text-center text-muted">{{ $hasilTes[0]->satuan ?: '-' }}</td>
                            @else
                                <td colspan="3" class="text-center text-muted fst-italic">Belum ada data nilai</td>
                            @endif

                            <td class="align-middle" rowspan="{{ $rowCount }}">
                                @if($dokumens->count() > 0)
                                    <div class="d-flex flex-column gap-1">
                                        @foreach($dokumens as $doc)
                                            <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="btn btn-xs btn-outline-info text-start text-truncate" style="max-width: 150px;">
                                                <i class="fas fa-file-alt me-1"></i> File
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted text-center d-block">-</span>
                                @endif
                            </td>
                        </tr>

                        @if($hasilTes->count() > 1)
                            @for($i = 1; $i < $hasilTes->count(); $i++)
                                <tr>
                                    <td>{{ $hasilTes[$i]->nama_keterampilan }}</td>
                                    <td class="text-center fw-bold">{{ $hasilTes[$i]->nilai }}</td>
                                    <td class="text-center text-muted">{{ $hasilTes[$i]->satuan ?: '-' }}</td>
                                </tr>
                            @endfor
                        @endif

                    @empty
                        <tr>
                            <td colspan="8" class="text-center p-5 text-muted bg-white">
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
            <div>{{ $atlets->appends(['tab' => 'keterampilan', 'search' => request('search'), 'tahun_keterampilan' => request('tahun_keterampilan'), 'cabor_id' => request('cabor_id')])->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

<script>
    function doExportKeterampilan(type) {
        const form = document.getElementById('form-filter-keterampilan');
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        
        params.append('export_keterampilan', type); 
        params.append('tab', 'keterampilan'); 
        
        window.location.href = "{{ route('admin.laporan.atlet') }}?" + params.toString();
    }
</script>