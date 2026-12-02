{{-- resources/views/admin/laporan/event/_table.blade.php --}}

<style>
    .bg-group-personal { background-color: #f8f9fa !important; }
    .bg-group-kontak { background-color: #fff3cd !important; } 
    .bg-group-ktp { background-color: #cff4fc !important; } 
    .bg-group-profesi { background-color: #d1e7dd !important; } 
    
    .table-hover tbody tr.main-row:hover td.bg-group-personal { background-color: #e9ecef !important; }
    .table-hover tbody tr.main-row:hover td.bg-group-kontak { background-color: #ffe69c !important; }
    .table-hover tbody tr.main-row:hover td.bg-group-ktp { background-color: #b6effb !important; }
    .table-hover tbody tr.main-row:hover td.bg-group-profesi { background-color: #badbcc !important; }

    .detail-row { background-color: #fcfcfc; }
    .detail-container { border: 1px solid #dee2e6; border-radius: 6px; padding: 15px; margin-top: 5px; margin-bottom: 15px; box-shadow: inset 0 0 5px rgba(0,0,0,0.05); }
    .cabor-header { background-color: #e9ecef; font-weight: bold; padding: 8px 12px; border-radius: 4px; margin-bottom: 10px; color: #333; }

    .list-custom { margin: 0; padding-left: 15px; list-style-type: disc; }
    .list-custom li { margin-bottom: 5px; }
    .ml-custom { margin-left: 10px; font-size: 11px; color: #555; }
    
    .nested-table {
        table-layout: fixed;
        white-space: normal !important; 
        word-wrap: break-word;
        width: 100%;
    }
</style>

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <form action="{{ route('admin.laporan.event') }}" method="GET" id="form-filter-laporan" class="m-0">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center flex-grow-1" style="min-width: 200px;">
                    <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">
                        <i class="fas fa-list me-2 text-primary"></i>Rekapitulasi Data Event Kejuaraan
                    </h4>
                </div>
                
                <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                    <div class="input-group input-group-sm shadow-sm" style="width: 220px;">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fa fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" 
                               placeholder="Cari Nama Event..." 
                               value="{{ request('search') }}">
                    </div>

                    <div class="mx-1 border-start h-100" style="min-height: 25px;"></div>

                    <button type="button" class="btn btn-primary btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" data-bs-toggle="modal" data-bs-target="#importModalEvent" title="Import Data Excel">
                        <i class="fas fa-file-import me-1"></i> Import
                    </button>

                    <button type="button" class="btn btn-success btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExport('excel')" title="Export ke Excel">
                        <i class="fas fa-file-excel"></i>
                    </button>
                    <button type="button" class="btn btn-danger btn-sm shadow-sm text-nowrap" style="border-radius: 4px;" onclick="doExport('pdf')" title="Export ke PDF">
                        <i class="fas fa-file-pdf"></i>
                    </button>

                    @if(request('search'))
                        <a href="{{ route('admin.laporan.event') }}" class="btn btn-outline-danger btn-sm shadow-sm" title="Reset Pencarian"><i class="fa fa-times"></i></a>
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
                        <th rowspan="2" class="border-end bg-white">Detail</th>
                        <th rowspan="2" class="border-end bg-white">No</th>
                        <th colspan="1" class="border-bottom bg-group-personal">1. IDENTITAS EVENT</th>
                        <th colspan="3" class="border-bottom bg-group-kontak text-dark">2. JADWAL PELAKSANAAN</th>
                        <th colspan="2" class="border-bottom bg-group-ktp text-dark">3. DATA CABOR & NOMOR</th>
                        <th colspan="1" class="border-bottom bg-group-profesi text-dark">4. STATISTIK PESERTA & MEDALI</th>
                        <th colspan="1" class="border-bottom bg-group-dokumen text-dark">5. VERIFIKASI</th>
                    </tr>
                    <tr>
                        <th class="bg-group-personal text-start">Nama Event & Jenis</th>
                        
                        <th class="bg-group-kontak">Tanggal Mulai</th>
                        <th class="bg-group-kontak">Tanggal Selesai</th>
                        <th class="bg-group-kontak">Status Waktu</th>
                        
                        <th class="bg-group-ktp text-start" style="min-width: 250px;">Daftar Cabor, Nomor & Spesialisasi</th>
                        <th class="bg-group-ktp">Total Cabor</th>
                        
                        <th class="bg-group-profesi text-start" style="min-width: 150px;">Rekapitulasi Medali</th>
                        
                        <th class="bg-group-dokumen">Status Dokumen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        @php
                            $isBerlangsung = \Carbon\Carbon::now()->between($event->tanggal_mulai, $event->tanggal_selesai);
                            $isSelesai = \Carbon\Carbon::now()->gt($event->tanggal_selesai);
                            
                            $statusWaktu = 'Akan Datang';
                            $badgeWaktu = 'bg-info';
                            if ($isBerlangsung) {
                                $statusWaktu = 'Berlangsung';
                                $badgeWaktu = 'bg-warning text-dark';
                            } elseif ($isSelesai) {
                                $statusWaktu = 'Selesai';
                                $badgeWaktu = 'bg-secondary';
                            }

                            $eventCabors = $event->eventCabors ?? collect();
                            $groupedEventCabors = $eventCabors->groupBy(function($item) {
                                return $item->cabor->nama_cabor ?? 'Lainnya';
                            });
                            $totalCaborUnik = $groupedEventCabors->count();

                            $eventMedals = isset($medalsData) ? collect($medalsData)->where('event_id', $event->id) : collect();
                            $totalPeserta   = $eventMedals->count() > 0 ? $eventMedals->count() : ($event->total_atlet ?? 0);
                            $totalEmas      = $eventMedals->where('medali', 'emas')->count();
                            $totalPerak     = $eventMedals->where('medali', 'perak')->count();
                            $totalPerunggu  = $eventMedals->where('medali', 'perunggu')->count();
                        @endphp

                        <tr class="main-row">
                            <td class="text-center bg-white border-end">
                                <button class="btn btn-sm btn-light border shadow-sm btn-toggle-detail" type="button" data-bs-toggle="collapse" data-bs-target="#detail-event-{{ $event->id }}" aria-expanded="false" aria-controls="detail-event-{{ $event->id }}">
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </td>
                            <td class="text-center fw-bold text-muted border-end bg-white align-middle">{{ ($events->currentPage()-1)*$events->perPage()+$loop->iteration }}</td>
                            
                            <td class="text-start bg-group-personal align-top py-3">
                                <div class="d-flex align-items-center">
                                    <div style="white-space: normal; min-width:180px;">
                                        <h6 class="fw-bold text-primary mb-1 lh-sm">{{ $event->nama_event }}</h6>
                                        <div class="small text-muted"><i class="fas fa-tag me-1"></i> {{ $event->jenis->nama_jenis ?? 'Umum' }}</div>
                                        <div class="mt-1">
                                            <a href="{{ route('admin.event.show', $event->id) }}" class="btn btn-xs btn-outline-primary" data-bs-toggle="tooltip" title="Lihat Profil Event">
                                                <i class="fa fa-eye"></i> Profil Event
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-center bg-group-kontak align-middle">{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}</td>
                            <td class="text-center bg-group-kontak align-middle">{{ \Carbon\Carbon::parse($event->tanggal_selesai)->format('d M Y') }}</td>
                            <td class="text-center bg-group-kontak align-middle">
                                <span class="badge {{ $badgeWaktu }}">{{ $statusWaktu }}</span>
                            </td>

                            <td class="text-start bg-group-ktp align-top py-3" style="white-space: normal;">
                                @if($groupedEventCabors->count() > 0)
                                    <ul class="list-custom mb-0">
                                        @foreach($groupedEventCabors as $caborName => $groupItems)
                                            <li>
                                                <strong class="text-dark">{{ $caborName }}</strong>
                                                <div class="ml-custom">
                                                    @foreach($groupItems as $ec)
                                                        @if($ec->nomors)
                                                            @foreach($ec->nomors as $nm)
                                                                <div class="mb-1"><i class="fas fa-flag text-secondary me-1" style="font-size: 9px;"></i> {{ $nm->nomor->no_cabor ?? '-' }}</div>
                                                                @if($nm->spesialis && $nm->spesialis->count() > 0)
                                                                    <div class="ps-3 border-start ms-2 mb-2">
                                                                        @foreach($nm->spesialis as $sp)
                                                                            <div>- {{ $sp->spesialis->spesialis ?? '-' }}</div>
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted fst-italic small">- Belum ada Cabor dipertandingkan -</span>
                                @endif
                            </td>
                            <td class="text-center bg-group-ktp fw-bold align-middle">
                                <div>{{ $totalCaborUnik }} <span class="text-muted fw-normal small d-block mt-1">Cabor</span></div>
                                <div class="mt-2">{{ $totalPeserta }} <span class="text-muted fw-normal small d-block mt-1">Atlet</span></div>
                            </td>

                            <td class="text-start bg-group-profesi align-top py-3">
                                <div class="fw-bold mb-2 text-dark"><i class="fas fa-users text-primary me-1"></i> Total: {{ $totalPeserta }} Atlet</div>
                                <div class="d-flex flex-column gap-1 small">
                                    <div><span class="badge bg-warning text-dark" style="width: 55px;">Emas</span> : {{ $totalEmas }}</div>
                                    <div><span class="badge bg-secondary text-white" style="width: 55px;">Perak</span> : {{ $totalPerak }}</div>
                                    <div><span class="badge text-white" style="width: 55px; background-color: #fd7e14;">Perunggu</span> : {{ $totalPerunggu }}</div>
                                </div>
                            </td>

                            <td class="text-center align-middle bg-group-dokumen">
                                @php
                                    $status = $event->status_verifikasi ?? 'pending'; 
                                    $verifierName = $event->verification && $event->verification->verifier ? $event->verification->verifier->name : 'Admin';
                                    $verifiedAt = $event->verification ? $event->verification->verified_at : null;
                                @endphp

                                @if($status == 'verified')
                                    <span class="badge bg-success rounded-pill mb-1" style="font-size: 10px;">
                                        <i class="fa fa-check-circle me-1"></i> Valid
                                    </span>
                                    <div class="text-muted fst-italic" style="font-size: 0.65rem; line-height: 1.2;">
                                        Oleh: <strong>{{ $verifierName }}</strong><br>
                                        {{ $verifiedAt ? \Carbon\Carbon::parse($verifiedAt)->format('d/m/y H:i') : '' }}
                                    </div>
                                @elseif($status == 'rejected')
                                    <span class="badge bg-danger rounded-pill mb-1" style="font-size: 10px;">
                                        <i class="fa fa-times-circle me-1"></i> Ditolak
                                    </span>
                                    <div class="text-muted fst-italic mb-1" style="font-size: 0.65rem;">
                                        Oleh: <strong>{{ $verifierName }}</strong>
                                    </div>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill" style="font-size: 10px;">
                                        <i class="fa fa-clock me-1"></i> Pending
                                    </span>
                                @endif
                            </td>
                        </tr>

                        <tr id="detail-event-{{ $event->id }}" class="collapse detail-row">
                            <td colspan="10" class="p-3 bg-light">
                                <div class="detail-container bg-white">
                                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-running me-2 text-primary"></i> Daftar Partisipasi Cabor & Atlet</h6>
                                    
                                    @if($groupedEventCabors->count() > 0)
                                        <div class="row">
                                            @foreach($groupedEventCabors as $caborName => $groupItems)
                                                <div class="col-12 mb-3">
                                                    <div class="cabor-header">
                                                        <i class="fas fa-medal text-warning me-2"></i> {{ $caborName }}
                                                    </div>
                                                    
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-bordered mb-0 nested-table">
                                                            <thead class="table-light text-center small text-muted">
                                                                <tr>
                                                                    <th style="width: 20%">Nomor Tanding</th>
                                                                    <th style="width: 25%">Spesialisasi / Kelas</th>
                                                                    <th style="width: 35%">Profil Atlet</th>
                                                                    <th style="width: 20%">Medali & Nilai</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php $caborHasAtlet = false; @endphp

                                                                @foreach($groupItems as $ec)
                                                                    @if($ec->nomors)
                                                                        @foreach($ec->nomors as $nm)
                                                                            @if($nm->spesialis && $nm->spesialis->count() > 0)
                                                                                @foreach($nm->spesialis as $sp)
                                                                                    
                                                                                    {{-- AMBIL PESERTA DARI TABEL EVENT MEDALS (YANG SUDAH DI-JOIN DI CONTROLLER) --}}
                                                                                    @php
                                                                                        $atletsInSpesialis = isset($eventMedals) ? collect($eventMedals)->where('event_cabor_nomor_sp_id', $sp->id) : collect();
                                                                                    @endphp
                                                                                    
                                                                                    @if($atletsInSpesialis->count() > 0)
                                                                                        @php $caborHasAtlet = true; @endphp
                                                                                        @foreach($atletsInSpesialis as $atletData)
                                                                                            <tr>
                                                                                                <td class="text-start fw-bold align-middle">{{ $nm->nomor->no_cabor ?? '-' }}</td>
                                                                                                <td class="text-start align-middle text-primary">{{ $sp->spesialis->spesialis ?? '-' }}</td>
                                                                                                
                                                                                                {{-- Data Atlet --}}
                                                                                                <td class="ps-3 py-2">
                                                                                                    <div class="d-flex align-items-center">
                                                                                                        <div class="me-3 position-relative" style="width: 40px; height: 40px; flex-shrink: 0;">
                                                                                                            @if(isset($atletData->foto) && $atletData->foto)
                                                                                                                <img src="{{ asset('storage/'.$atletData->foto) }}" class="rounded-circle border shadow-sm" style="width: 100%; height: 100%; object-fit: cover;">
                                                                                                            @else
                                                                                                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center shadow-sm border" style="width: 100%; height: 100%; font-size: 14px; font-weight: bold;">
                                                                                                                    {{ substr($atletData->nama_lengkap ?? 'A', 0, 1) }}
                                                                                                                </div>
                                                                                                            @endif
                                                                                                        </div>
                                                                                                        <div>
                                                                                                            <h6 class="fw-bold mb-0 text-dark">{{ $atletData->nama_lengkap ?? 'Nama Tidak Diketahui' }}</h6>
                                                                                                            <div class="small text-muted mt-1" style="font-size: 11px;">
                                                                                                                @php $jk = strtolower($atletData->gender ?? 'putra'); @endphp
                                                                                                                <i class="fas fa-{{ $jk == 'putra' ? 'mars text-primary' : 'venus text-danger' }} me-1"></i> {{ ucfirst($jk) }} | {{ $atletData->nama_kabupaten ?? 'Umum' }}
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </td>

                                                                                                <td class="text-center align-middle">
                                                                                                    @if($atletData->medali == 'emas')
                                                                                                        <span class="badge bg-warning text-dark"><i class="fas fa-medal me-1"></i> Emas</span>
                                                                                                    @elseif($atletData->medali == 'perak')
                                                                                                        <span class="badge bg-secondary text-white"><i class="fas fa-medal me-1"></i> Perak</span>
                                                                                                    @elseif($atletData->medali == 'perunggu')
                                                                                                        <span class="badge text-white" style="background-color: #fd7e14;"><i class="fas fa-medal me-1"></i> Perunggu</span>
                                                                                                    @else
                                                                                                        <span class="text-muted small">- Kosong -</span>
                                                                                                    @endif
                                                                                                    
                                                                                                    @if($atletData->nilai)
                                                                                                        <div class="small fw-bold mt-1 text-success">Nilai: {{ $atletData->nilai }}</div>
                                                                                                    @endif
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endforeach
                                                                                    @endif
                                                                                    
                                                                                @endforeach
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                                @endforeach
                                                                
                                                                @if(!$caborHasAtlet)
                                                                    <tr>
                                                                        <td colspan="4" class="text-center text-muted fst-italic py-3 small">Belum ada atlet yang diinput/memiliki perolehan untuk cabor ini.</td>
                                                                    </tr>
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="alert alert-light text-center border text-muted py-4 mb-0">
                                            <i class="fas fa-exclamation-circle fa-2x mb-2 opacity-50"></i><br>
                                            Event ini belum mendaftarkan Cabang Olahraga dan Peserta.
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted p-5 bg-white">
                                <i class="fa fa-calendar-times fa-3x mb-3 text-secondary opacity-25"></i><br>
                                <h6 class="fw-bold">Data Event Belum Tersedia.</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Menampilkan {{ $events->firstItem() ?? 0 }} - {{ $events->lastItem() ?? 0 }} dari {{ $events->total() }} baris</div>
            <div>{{ $events->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

<div class="modal fade" id="importModalEvent" tabindex="-1" aria-labelledby="importModalLabelEvent" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.laporan.event.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark" id="importModalLabelEvent">
                        <i class="fas fa-file-import me-2 text-primary"></i>Import Data Event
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
                        <a href="{{ route('admin.laporan.event.template') }}" class="btn btn-success btn-sm shadow-sm">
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

<script>
    function doExport(type) {
        const form = document.getElementById('form-filter-laporan');
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        params.append('export', type);
        window.location.href = "{{ route('admin.laporan.event') }}?" + params.toString();
    }

    document.addEventListener('DOMContentLoaded', function () {
        var collapseElements = document.querySelectorAll('.collapse');
        collapseElements.forEach(function (collapse) {
            collapse.addEventListener('show.bs.collapse', function () {
                var btn = document.querySelector('[data-bs-target="#' + this.id + '"] i');
                if(btn) { btn.classList.remove('fa-chevron-down'); btn.classList.add('fa-chevron-up'); }
            });
            collapse.addEventListener('hide.bs.collapse', function () {
                var btn = document.querySelector('[data-bs-target="#' + this.id + '"] i');
                if(btn) { btn.classList.remove('fa-chevron-up'); btn.classList.add('fa-chevron-down'); }
            });
        });
    });
</script>