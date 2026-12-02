{{-- resources/views/admin/event/_show_tab_peserta_content.blade.php --}}

<div class="row fade-in-animation">
    
    @php
        $groupedData = $data->groupBy(function($item) {
            return $item->eventCabor->cabor->nama_cabor ?? 'Lainnya';
        });

        $totalPeserta   = $data->count();
        $totalEmas      = $data->where('medali', 'emas')->count();
        $totalPerak     = $data->where('medali', 'perak')->count();
        $totalPerunggu  = $data->where('medali', 'perunggu')->count();
        
        $isAtletRole = auth()->user()->hasRole('atlet');
    @endphp

    <div class="col-12 mb-4">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #1572e8 !important;">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="bg-primary-gradient p-3 rounded-circle text-white me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <p class="text-muted text-uppercase fw-bold small mb-0">Peserta</p>
                            <h4 class="mb-0 fw-bold text-dark">{{ $totalPeserta }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #ffc107 !important;">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="bg-warning p-3 rounded-circle text-white me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-medal"></i>
                        </div>
                        <div>
                            <p class="text-muted text-uppercase fw-bold small mb-0">Emas</p>
                            <h4 class="mb-0 fw-bold text-dark">{{ $totalEmas }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #6c757d !important;">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="bg-secondary p-3 rounded-circle text-white me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-medal"></i>
                        </div>
                        <div>
                            <p class="text-muted text-uppercase fw-bold small mb-0">Perak</p>
                            <h4 class="mb-0 fw-bold text-dark">{{ $totalPerak }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #fd7e14 !important;">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="bg-orange p-3 rounded-circle text-white me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-medal"></i>
                        </div>
                        <div>
                            <p class="text-muted text-uppercase fw-bold small mb-0">Perunggu</p>
                            <h4 class="mb-0 fw-bold text-dark">{{ $totalPerunggu }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="{{ isset($parent) && !$isAtletRole ? 'col-md-8' : 'col-md-12' }}">
        
        @forelse($groupedData as $caborName => $rows)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom border-primary border-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary-gradient p-2 rounded me-2 shadow-sm text-white" style="width: 32px; height: 32px; display:flex; justify-content:center; align-items:center;">
                                <i class="fas fa-medal" style="font-size: 14px;"></i>
                            </div>
                            <h5 class="card-title fw-bold text-primary mb-0 text-uppercase">
                                {{ $caborName }}
                            </h5>
                        </div>
                        <span class="badge bg-light text-primary border border-primary">{{ $rows->count() }} Atlet</span>
                    </div>
                </div>

                <div class="card-body px-0 pb-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="bg-light text-center text-uppercase font-weight-bold text-muted small">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="30%" class="text-start ps-4">Profil Atlet</th>
                                    <th width="20%" class="text-start">Kategori Lomba</th>
                                    <th width="15%" class="text-start">Kontingen</th>
                                    <th width="10%" class="text-center">Medali</th>
                                    <th width="10%" class="text-center">Nilai</th>
                                    
                                    @if(!$isAtletRole)
                                        <th width="10%">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach($rows as $row)
                                    <tr>
                                        <td class="text-center text-muted fw-bold">{{ $no++ }}</td>
                                        
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3 position-relative" style="width: 45px; height: 45px; flex-shrink: 0;">
                                                    @if($row->atlet->foto)
                                                        <img src="{{ asset('storage/'.$row->atlet->foto) }}" class="rounded-circle border shadow-sm" style="width: 100%; height: 100%; object-fit: cover;">
                                                    @else
                                                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center shadow-sm border" style="width: 100%; height: 100%; font-size: 14px; font-weight: bold;">
                                                            {{ substr($row->atlet->nama_lengkap, 0, 1) }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-dark text-truncate" style="max-width: 180px;">
                                                        {{ $row->atlet->nama_lengkap }}
                                                    </h6>
                                                    <div class="small text-muted mt-1" style="font-size: 11px;">
                                                        <i class="fas fa-{{ $row->atlet->gender == 'putra' ? 'mars text-primary' : 'venus text-danger' }} me-1"></i> 
                                                        {{ ucfirst($row->atlet->gender) }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-start small">
                                            <div class="fw-bold text-dark">{{ $row->eventCaborNomor->nomor->no_cabor ?? '-' }}</div>
                                            <div class="text-primary fst-italic">{{ $row->eventCaborNomorSpesialis->spesialis->spesialis ?? '-' }}</div>
                                        </td>

                                        <td class="text-start">
                                            <div class="fw-bold text-dark" style="font-size: 11px;">
                                                {{ $row->atlet->kabupaten ? \Illuminate\Support\Str::title(str_replace(['KABUPATEN', 'KOTA'], '', $row->atlet->kabupaten->nama)) : '-' }}
                                            </div>
                                        </td>
                                        
                                        <td class="text-center">
                                            @if($isAtletRole)
                                                {{-- View Readonly Untuk Atlet --}}
                                                @if($row->medali == 'emas')
                                                    <span class="badge bg-warning text-dark border border-warning">🥇 Emas</span>
                                                @elseif($row->medali == 'perak')
                                                    <span class="badge bg-secondary text-white border border-secondary">🥈 Perak</span>
                                                @elseif($row->medali == 'perunggu')
                                                    <span class="badge bg-orange text-white border border-orange">🥉 Perunggu</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            @else
                                                <form action="{{ route('admin.event.atlet.update', $row->id) }}" method="POST" id="form-medali-{{ $row->id }}">
                                                    @csrf @method('PUT')
                                                    <select name="medali" 
                                                            class="form-select form-select-sm text-center fw-bold {{ $row->medali == 'emas' ? 'bg-warning text-dark border-warning' : ($row->medali == 'perak' ? 'bg-secondary text-white' : ($row->medali == 'perunggu' ? 'bg-orange text-white' : '')) }}" 
                                                            onchange="document.getElementById('form-medali-{{ $row->id }}').submit()"
                                                            style="min-width: 110px;">
                                                        <option value="none" {{ $row->medali == 'none' ? 'selected' : '' }}>- Kosong -</option>
                                                        <option value="emas" {{ $row->medali == 'emas' ? 'selected' : '' }}>🥇 Emas</option>
                                                        <option value="perak" {{ $row->medali == 'perak' ? 'selected' : '' }}>🥈 Perak</option>
                                                        <option value="perunggu" {{ $row->medali == 'perunggu' ? 'selected' : '' }}>🥉 Perunggu</option>
                                                    </select>
                                                    <input type="hidden" name="nilai" value="{{ $row->nilai }}">
                                                </form>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            @if($isAtletRole)
                                                <span class="fw-bold">{{ $row->nilai ?: '-' }}</span>
                                            @else
                                                <form action="{{ route('admin.event.atlet.update', $row->id) }}" method="POST" id="form-nilai-{{ $row->id }}">
                                                    @csrf @method('PUT')
                                                    <input type="hidden" name="medali" value="{{ $row->medali }}">
                                                    <input type="text" name="nilai" class="form-control form-control-sm text-center fw-bold" value="{{ $row->nilai }}" placeholder="-" onblur="document.getElementById('form-nilai-{{ $row->id }}').submit()" style="min-width: 70px;">
                                                </form>
                                            @endif
                                        </td>

                                        @if(!$isAtletRole)
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <form action="{{ route('admin.event.atlet.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus atlet dari event ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body text-center py-5">
                    <div class="mb-3"><i class="fas fa-user-slash fa-3x opacity-25 text-muted"></i></div>
                    <h6 class="fw-bold text-muted">Belum ada peserta terdaftar</h6>
                    @if(!isset($parent))
                        <p class="small text-muted mb-0">Silakan gunakan filter di atas untuk melihat data yang lebih spesifik.</p>
                    @else
                        @if(!$isAtletRole)
                            <p class="small text-muted mb-0">Silakan tambahkan peserta dari panel di sebelah kanan.</p>
                        @endif
                    @endif
                </div>
            </div>
        @endforelse
    </div>

    @if(isset($parent) && !$isAtletRole)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4 sticky-top" style="top: 20px; z-index: 100;">
                <div class="card-header bg-white py-3">
                    <h4 class="card-title fw-bold text-success mb-0"><i class="fas fa-user-plus me-2"></i> Tambah Peserta</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info small py-2">
                        <strong>Target:</strong> {{ $parent->spesialis->spesialis }}
                    </div>

                    <div class="input-group input-group-sm mb-3">
                        <span class="input-group-text bg-light border-end-0"><i class="fa fa-search text-muted"></i></span>
                        <input type="text" id="searchAtlet" class="form-control border-start-0 bg-light" placeholder="Cari nama atlet...">
                    </div>
                    
                    <div class="list-group list-group-flush border rounded" id="atletList" style="max-height: 400px; overflow-y: auto;">
                        @forelse($masterAtlets as $atlet)
                            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center atlet-item p-3 border-bottom">
                                <div class="d-flex align-items-center">
                                    <div class="me-3 position-relative" style="width: 35px; height: 35px;">
                                        @if($atlet->foto)
                                            <img src="{{ asset('storage/'.$atlet->foto) }}" class="rounded-circle border" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-light text-muted d-flex align-items-center justify-content-center border" style="width: 100%; height: 100%; font-size: 12px; font-weight: bold;">
                                                {{ substr($atlet->nama_lengkap, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark small mb-0">{{ $atlet->nama_lengkap }}</div>
                                        <div class="text-muted small" style="font-size: 10px;">{{ $atlet->kabupaten->nama ?? 'Umum' }}</div>
                                    </div>
                                </div>
                                <form action="{{ route('admin.event.atlet.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="event_id" value="{{ $event->id }}">
                                    <input type="hidden" name="atlet_id" value="{{ $atlet->id }}">
                                    
                                    <input type="hidden" name="event_cabor_id" value="{{ $parent->eventCaborNomor->event_cabor_id }}">
                                    <input type="hidden" name="event_cabor_nomor_id" value="{{ $parent->event_cabor_nomor_id }}">
                                    <input type="hidden" name="event_cabor_nomor_sp_id" value="{{ $parent->id }}">
                                    <input type="hidden" name="event_cabor_id_filter" value="{{ $selectedCabor ?? $parent->eventCaborNomor->event_cabor_id }}">
                                    <input type="hidden" name="event_cabor_nomor_id_filter" value="{{ $selectedNomor ?? $parent->eventCaborNomor_id }}">

                                    <button type="submit" class="btn btn-success btn-sm p-1 px-2 shadow-sm rounded-circle"><i class="fas fa-plus"></i></button>
                                </form>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fas fa-exclamation-circle fa-2x mb-2 opacity-50"></i><br>
                                Tidak ada atlet yang tersedia untuk spesialisasi ini.<br>
                                Pastikan data <strong>Master Atlet</strong> sudah memiliki Cabor/Nomor yang sesuai.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    document.getElementById('searchAtlet').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let items = document.querySelectorAll('.atlet-item');

        items.forEach(function(item) {
            let text = item.textContent.toLowerCase();
            if(text.includes(filter)) {
                item.style.display = "";
            } else {
                item.style.display = "none";
            }
        });
    });
</script>