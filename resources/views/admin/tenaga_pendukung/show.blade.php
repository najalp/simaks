{{-- resources/views/admin/tenaga_pendukung/show.blade.php --}}
@extends('layouts.admin')
@section('title', 'Detail Tenaga Pendukung')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Detail Tenaga Pendukung</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.tenaga-pendukung.index') }}">Tenaga Pendukung</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>{{ $tenagaPendukung->nama_lengkap }}</a></li>
        </ul>
    </div>

    @if($tenagaPendukung->status_verifikasi == 'pending')
        <div class="alert alert-warning shadow-sm border-0 mb-4" style="border-left: 5px solid #ffad46 !important;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="bg-warning text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="fas fa-exclamation-triangle fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Menunggu Verifikasi</h5>
                        <p class="mb-0 small text-muted">Data ini belum diverifikasi oleh Admin. Data belum tampil di publik.</p>
                    </div>
                </div>
                
                @if(auth()->user()->hasRole(['admin', 'super-admin']))
                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.verifikasi.update', ['type' => 'tenaga_pendukung', 'id' => $tenagaPendukung->id]) }}" method="POST">
                            @csrf <input type="hidden" name="action" value="verify">
                            <button type="submit" class="btn btn-success btn-sm fw-bold px-3 shadow-sm">
                                <i class="fa fa-check me-1"></i> Setujui
                            </button>
                        </form>
                        <button type="button" class="btn btn-danger btn-sm fw-bold px-3 shadow-sm" 
                            onclick="promptTolak('{{ route('admin.verifikasi.update', ['type' => 'tenaga_pendukung', 'id' => $tenagaPendukung->id]) }}')">
                            <i class="fa fa-times me-1"></i> Tolak
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @elseif($tenagaPendukung->status_verifikasi == 'rejected')
        <div class="alert alert-danger shadow-sm border-0 mb-4" style="border-left: 5px solid #f25961 !important;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="bg-danger text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="fas fa-times-circle fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Data Ditolak</h5>
                        <p class="mb-0 text-danger">
                            <strong>Alasan Penolakan:</strong> "{{ $tenagaPendukung->catatan_verifikasi }}"
                        </p>
                    </div>
                </div>
                <div class="ms-auto">
                    <a href="{{ route('admin.tenaga-pendukung.edit', $tenagaPendukung->id) }}" class="btn btn-warning btn-sm fw-bold text-dark shadow-sm">
                        <i class="fa fa-edit me-1"></i> Perbaiki Data
                    </a>
                </div>
            </div>
        </div>
    @endif

    @include('admin.tenaga_pendukung._edit_header', ['readonly' => true])

    <div class="card mb-4 border-0 shadow-sm" style="border-radius: 8px;">
        <div class="card-body p-3">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
                
                <ul class="nav nav-pills nav-secondary">
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab == 'profil' ? 'active' : '' }} fw-bold" 
                           href="{{ route('admin.tenaga-pendukung.show', ['tenagaPendukung' => $tenagaPendukung->id, 'tab' => 'profil']) }}">
                            <i class="fas fa-user-tie me-2"></i> Profil & Identitas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab == 'documents' ? 'active' : '' }} fw-bold" 
                           href="{{ route('admin.tenaga-pendukung.show', ['tenagaPendukung' => $tenagaPendukung->id, 'tab' => 'documents']) }}">
                            <i class="fas fa-file-alt me-2"></i> Dokumen
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center mt-3 mt-md-0 text-muted ms-md-auto">
                    <i class="fas fa-info-circle me-2 text-primary"></i>
                    <small class="mb-0 fw-bold">Mode Lihat: {{ $tenagaPendukung->nama_lengkap }}</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if(view()->exists($tabView))
                <div class="fade-in-animation">
                    @include($tabView)
                </div>
            @else
                <div class="alert alert-danger shadow-sm border-0">
                    <h5 class="fw-bold"><i class="fas fa-bug me-2"></i> View Tidak Ditemukan</h5>
                    <p>File view <strong>{{ $tabView }}</strong> belum dibuat.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function promptTolak(url) {
        let catatan = prompt("Masukkan alasan penolakan (Wajib diisi):", "Data belum lengkap/sesuai");

        if (catatan != null && catatan.trim() !== "") {
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = url;

            let csrfInput = document.createElement('input'); csrfInput.type = 'hidden'; csrfInput.name = '_token'; csrfInput.value = '{{ csrf_token() }}'; form.appendChild(csrfInput);
            let actionInput = document.createElement('input'); actionInput.type = 'hidden'; actionInput.name = 'action'; actionInput.value = 'reject'; form.appendChild(actionInput);
            let noteInput = document.createElement('input'); noteInput.type = 'hidden'; noteInput.name = 'catatan'; noteInput.value = catatan; form.appendChild(noteInput);

            document.body.appendChild(form);
            form.submit();
        } else if (catatan !== null) {
            alert("Alasan penolakan tidak boleh kosong!");
        }
    }
</script>

<style>
    .fade-in-animation { animation: fadeIn ease 0.5s; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection