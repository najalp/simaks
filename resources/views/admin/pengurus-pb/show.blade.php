{{-- resources/views/admin/pengurus-pb/show.blade.php --}}
@extends('layouts.admin')
@section('title', 'Detail Pengurus PB')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Detail Pengurus PB</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.pengurus-pb.index') }}">Pengurus PB</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>{{ $pengurusPb->nama_singkat }}</a></li>
        </ul>
    </div>

    @if($pengurusPb->status_verifikasi == 'pending')
        <div class="alert alert-warning shadow-sm border-0 mb-4" style="border-left: 5px solid #ffad46 !important;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="bg-warning text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="fas fa-exclamation-triangle fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Menunggu Verifikasi</h5>
                        <p class="mb-0 small text-muted">Data organisasi ini belum diverifikasi oleh Admin.</p>
                    </div>
                </div>
                @if(auth()->user()->hasRole(['admin', 'super-admin']))
                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.verifikasi.update', ['type' => 'pengurus_pb', 'id' => $pengurusPb->id]) }}" method="POST">
                            @csrf <input type="hidden" name="action" value="verify">
                            <button type="submit" class="btn btn-success btn-sm fw-bold px-3 shadow-sm"><i class="fa fa-check me-1"></i> Setujui</button>
                        </form>
                        <button type="button" class="btn btn-danger btn-sm fw-bold px-3 shadow-sm" onclick="promptTolak('{{ route('admin.verifikasi.update', ['type' => 'pengurus_pb', 'id' => $pengurusPb->id]) }}')">
                            <i class="fa fa-times me-1"></i> Tolak
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @elseif($pengurusPb->status_verifikasi == 'rejected')
        <div class="alert alert-danger shadow-sm border-0 mb-4" style="border-left: 5px solid #f25961 !important;">
            <div class="d-flex align-items-center">
                <div class="bg-danger text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                    <i class="fas fa-times-circle fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1 text-dark">Data Ditolak</h5>
                    <p class="mb-0 text-danger">Alasan: "{{ $pengurusPb->catatan_verifikasi }}"</p>
                </div>
            </div>
        </div>
    @endif

    @include('admin.pengurus-pb._edit_header', ['readonly' => true])

    <div class="card mb-4 border-0 shadow-sm" style="border-radius: 8px;">
        <div class="card-body p-3">
            <ul class="nav nav-pills nav-secondary">
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab == 'profil' ? 'active' : '' }} fw-bold" 
                       href="{{ route('admin.pengurus-pb.show', ['pengurus_pb' => $pengurusPb->id, 'tab' => 'profil']) }}">
                        <i class="fas fa-building me-2"></i> Profil Organisasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab == 'cabor' ? 'active' : '' }} fw-bold" 
                       href="{{ route('admin.pengurus-pb.show', ['pengurus_pb' => $pengurusPb->id, 'tab' => 'cabor']) }}">
                        <i class="fas fa-medal me-2"></i> Data Cabor
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab == 'atlet' ? 'active' : '' }} fw-bold" 
                       href="{{ route('admin.pengurus-pb.show', ['pengurus_pb' => $pengurusPb->id, 'tab' => 'atlet']) }}">
                        <i class="fas fa-users me-2"></i> Data Atlet
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if($activeTab == 'profil')
                @include('admin.pengurus-pb._show_profil')

            @elseif($activeTab == 'cabor')
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Daftar Cabor Binaan</h5>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Nama Cabor</th>
                                        <th>Nomor Tanding</th>
                                        <th>Jumlah Atlet</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($cabors as $cabor)
                                        <tr>
                                            <td class="fw-bold">{{ $cabor->nama_cabor }}</td>
                                            <td>
                                                @foreach($cabor->nomors as $nomor)
                                                    <span class="badge bg-light text-dark border me-1">{{ $nomor->no_cabor }}</span>
                                                @endforeach
                                            </td>
                                            <td>{{ $cabor->atlets_count ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center text-muted">Belum ada data cabor.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $cabors->links() }}
                    </div>
                </div>

            @elseif($activeTab == 'atlet')
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Daftar Atlet Binaan</h5>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Nama Atlet</th>
                                        <th>Cabor</th>
                                        <th>Nomor / Kelas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($atlets as $atlet)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $atlet->foto_url }}" class="avatar-img rounded-circle me-2" style="width:30px;height:30px;">
                                                    <span class="fw-bold">{{ $atlet->nama_lengkap }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $atlet->cabor->nama_cabor ?? '-' }}</td>
                                            <td>{{ $atlet->nomor->no_cabor ?? '-' }} / {{ $atlet->kategori->spesialis ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center text-muted">Belum ada data atlet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $atlets->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function promptTolak(url) {
        let catatan = prompt("Masukkan alasan penolakan:", "Data belum lengkap");
        if (catatan) {
            let form = document.createElement('form'); form.method = 'POST'; form.action = url;
            let csrf = document.createElement('input'); csrf.type='hidden'; csrf.name='_token'; csrf.value='{{ csrf_token() }}'; form.appendChild(csrf);
            let act = document.createElement('input'); act.type='hidden'; act.name='action'; act.value='reject'; form.appendChild(act);
            let note = document.createElement('input'); note.type='hidden'; note.name='catatan'; note.value=catatan; form.appendChild(note);
            document.body.appendChild(form); form.submit();
        }
    }
</script>
@endsection