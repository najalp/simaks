{{-- resources/views/admin/cabor/show.blade.php --}}
@extends('layouts.admin')
@section('title', 'Detail Data Cabor')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Detail Cabang Olahraga</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.cabor.index') }}">Manajemen Cabor</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>{{ $cabor->nama_cabor }}</a></li>
        </ul>
    </div>

    @if($cabor->status_verifikasi == 'pending')
        <div class="alert alert-warning shadow-sm border-0 mb-4" style="border-left: 5px solid #ffad46 !important;">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle fa-2x text-warning me-3"></i>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Menunggu Verifikasi</h5>
                        <p class="mb-0 small text-muted">Data ini belum diverifikasi Admin.</p>
                    </div>
                </div>
                @if(auth()->user()->hasRole(['admin', 'super-admin']))
                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.verifikasi.update', ['type' => 'cabor', 'id' => $cabor->id]) }}" method="POST">
                            @csrf <input type="hidden" name="action" value="verify">
                            <button type="submit" class="btn btn-success btn-sm fw-bold px-3 shadow-sm"><i class="fa fa-check me-1"></i> Setujui</button>
                        </form>
                        <button type="button" class="btn btn-danger btn-sm fw-bold px-3 shadow-sm" onclick="promptTolak('{{ route('admin.verifikasi.update', ['type' => 'cabor', 'id' => $cabor->id]) }}')">
                            <i class="fa fa-times me-1"></i> Tolak
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @elseif($cabor->status_verifikasi == 'rejected')
        <div class="alert alert-danger shadow-sm border-0 mb-4" style="border-left: 5px solid #f25961 !important;">
            <div class="d-flex align-items-center">
                <i class="fas fa-times-circle fa-2x text-danger me-3"></i>
                <div>
                    <h5 class="fw-bold mb-1 text-dark">Data Ditolak</h5>
                    <p class="mb-0 text-danger">Alasan: "{{ $cabor->catatan_verifikasi }}"</p>
                </div>
            </div>
        </div>
    @endif

    @include('admin.cabor._edit_header', ['readonly' => true])

    <div class="row mt-4">
        <div class="col-md-12">
            <fieldset disabled="disabled">
                @include('admin.cabor._edit_identity', ['readonly' => true])
            </fieldset>

            @if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $cabor->user_id)
                <div class="card border-0 shadow-sm mt-3" style="border-radius: 8px;">
                    <div class="card-body text-end">
                        <a href="{{ route('admin.cabor.edit', $cabor->id) }}" class="btn btn-warning text-dark fw-bold px-5 shadow-sm">
                            <i class="fas fa-edit me-2"></i> Edit Data
                        </a>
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