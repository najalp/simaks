{{-- resources/views/admin/atlet/event/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Kelola Peserta Event')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Kelola Peserta & Hasil</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.event.show', $event->id) }}">{{ $event->nama_event }}</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>Peserta</a></li>
        </ul>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body bg-light rounded">
            <form action="{{ route('admin.event.atlet.index') }}" method="GET">
                <input type="hidden" name="event_id" value="{{ $event->id }}">
                <div class="row g-2 align-items-end">
                    
                    <div class="col-md-3">
                        <label class="small fw-bold">Cabang Olahraga</label>
                        <select name="cabor" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Pilih Cabor --</option>
                            @foreach($eventCabors->unique('cabor_id') as $ec)
                                <option value="{{ $ec->cabor_id }}" {{ $selectedCabor == $ec->cabor_id ? 'selected' : '' }}>
                                    {{ $ec->cabor->nama_cabor }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="small fw-bold">Nomor Tanding</label>
                        <select name="nomor" class="form-select form-select-sm" onchange="this.form.submit()" {{ !$selectedCabor ? 'disabled' : '' }}>
                            <option value="">-- Pilih Nomor --</option>
                            @if($selectedCabor)
                                @php 
                                    $currentCabor = $eventCabors->where('cabor_id', $selectedCabor)->first(); 
                                @endphp
                                @if($currentCabor)
                                    @foreach($currentCabor->nomors as $nm)
                                        <option value="{{ $nm->id }}" {{ $selectedNomor == $nm->id ? 'selected' : '' }}>
                                            {{ $nm->nomor->no_cabor }} 
                                            {{ !empty($nm->nomor->gender) ? '('.ucfirst($nm->nomor->gender).')' : '' }}
                                        </option>
                                    @endforeach
                                @endif
                            @endif
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="small fw-bold">Spesialisasi</label>
                        <select name="spesialis" class="form-select form-select-sm" onchange="this.form.submit()" {{ !$selectedNomor ? 'disabled' : '' }}>
                            <option value="">-- Pilih Spesialis --</option>
                            @foreach($tabs as $tab)
                                <option value="{{ $tab->id }}" {{ $selectedSpesialis == $tab->id ? 'selected' : '' }}>
                                    {{ $tab->spesialis->spesialis }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.event.show', $event->id) }}" class="btn btn-sm btn-secondary w-100">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Detail
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($selectedSpesialis && $parent)
    <div class="row">
        
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h4 class="card-title fw-bold text-dark mb-0">Peserta Terdaftar</h4>
                        <span class="badge bg-primary">{{ $data->where('is_event', true)->count() }} Atlet</span>
                    </div>
                </div>
                <div class="card-body px-0 pb-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="bg-light text-center text-uppercase font-weight-bold text-muted small">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="30%" class="text-start ps-4">Profil Atlet</th>
                                    <th width="20%" class="text-start">Kontingen</th>
                                    <th width="15%" class="text-center">Medali</th>
                                    <th width="15%" class="text-center">Nilai</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @forelse($data->where('is_event', true) as $row)
                                    <tr>
                                        <td class="text-center text-muted fw-bold">{{ $no++ }}</td>
                                        
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3 position-relative" style="width: 45px; height: 45px; flex-shrink: 0;">
                                                    @if($row->atlet->foto)
                                                        <img src="{{ asset('storage/'.$row->atlet->foto) }}" alt="..." class="rounded-circle border shadow-sm" style="width: 100%; height: 100%; object-fit: cover;">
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
                                                    <div class="small text-muted mt-1">
                                                        <i class="fas fa-{{ $row->atlet->gender == 'putra' ? 'mars text-primary' : 'venus text-danger' }} me-1"></i> 
                                                        {{ ucfirst($row->atlet->gender) }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-start">
                                            @if($row->atlet->kabupaten)
                                                <div class="fw-bold text-dark" style="font-size: 11px;">
                                                    {{ \Illuminate\Support\Str::title(str_replace(['KABUPATEN', 'KOTA'], '', $row->atlet->kabupaten->nama)) }}
                                                </div>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <form action="{{ route('admin.event.atlet.update', $row->id) }}" method="POST" id="form-medali-{{ $row->id }}">
                                                @csrf @method('PUT')
                                                <select name="medali" class="form-select form-select-sm text-center fw-bold {{ $row->medali == 'emas' ? 'bg-warning text-dark border-warning' : ($row->medali == 'perak' ? 'bg-secondary text-white' : ($row->medali == 'perunggu' ? 'bg-orange text-white' : '')) }}" onchange="document.getElementById('form-medali-{{ $row->id }}').submit()">
                                                    <option value="none" {{ $row->medali == 'none' ? 'selected' : '' }}>-</option>
                                                    <option value="emas" {{ $row->medali == 'emas' ? 'selected' : '' }}>Emas</option>
                                                    <option value="perak" {{ $row->medali == 'perak' ? 'selected' : '' }}>Perak</option>
                                                    <option value="perunggu" {{ $row->medali == 'perunggu' ? 'selected' : '' }}>Perunggu</option>
                                                </select>
                                                <input type="hidden" name="nilai" value="{{ $row->nilai }}">
                                            </form>
                                        </td>

                                        <td class="text-center">
                                            <form action="{{ route('admin.event.atlet.update', $row->id) }}" method="POST" id="form-nilai-{{ $row->id }}">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="medali" value="{{ $row->medali }}">
                                                <input type="text" name="nilai" class="form-control form-control-sm text-center fw-bold" value="{{ $row->nilai }}" placeholder="-" onblur="document.getElementById('form-nilai-{{ $row->id }}').submit()">
                                            </form>
                                        </td>

                                        <td class="text-center">
                                            <form action="{{ route('admin.event.atlet.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus atlet dari event ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-danger btn-sm p-1 px-2 shadow-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="mb-3"><i class="fas fa-user-slash fa-3x opacity-25"></i></div>
                                            <h6 class="fw-bold">Belum ada peserta terdaftar</h6>
                                            <p class="small">Silakan tambahkan peserta dari panel di sebelah kanan.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h4 class="card-title fw-bold text-success mb-0"><i class="fas fa-user-plus me-2"></i> Tambah Peserta</h4>
                </div>
                <div class="card-body">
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

    </div>
    @else
        <div class="alert alert-info text-center shadow-sm border-0 py-5">
            <i class="fas fa-arrow-up mb-3 fa-3x opacity-50"></i><br>
            <h5 class="fw-bold">Pilih Kategori Lomba</h5>
            <p class="text-muted mb-0">Silakan pilih <strong>Cabang Olahraga, Nomor Tanding, dan Spesialisasi</strong> pada filter di atas untuk mulai mengelola peserta.</p>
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

<style>
    .bg-orange { background-color: #fd7e14 !important; }
</style>
@endsection