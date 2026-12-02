{{-- resources/views/admin/atlet/show.blade.php --}}
@extends('layouts.admin')
@section('title', 'Detail Data Atlet')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .menu-dinamis-wrapper {
        width: 100%;
        display: flex;
        flex-wrap: nowrap !important;
        justify-content: space-between;
        gap: 5px;
    }
    .menu-dinamis-item {
        flex: 1 1 0;
        min-width: 0;
    }
    .menu-dinamis-link {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px 4px !important;
        font-size: clamp(9px, 0.9vw, 14px) !important;
        text-align: center;
        white-space: nowrap;
        transition: all 0.2s ease-in-out;
    }
    .menu-dinamis-link i {
        font-size: clamp(12px, 1.2vw, 16px) !important;
        margin-right: 6px;
    }

    @media (max-width: 768px) {
        .menu-dinamis-link {
            flex-direction: column;
            white-space: normal;
            line-height: 1.2;
            padding: 8px 2px !important;
            font-size: clamp(8px, 2.5vw, 11px) !important;
        }
        .menu-dinamis-link i {
            margin-right: 0 !important;
            margin-bottom: 4px;
            font-size: clamp(14px, 4vw, 18px) !important;
        }
    }

    .fade-in-animation {
        animation: fadeIn ease 0.5s;
    }
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Detail Data Atlet</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.atlet.index') }}">Data Atlet</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>{{ $atlet->nama_lengkap }}</a></li>
        </ul>
    </div>

    @if($atlet->status_verifikasi == 'pending')
        <div class="alert alert-warning shadow-sm border-0 mb-4" style="border-left: 5px solid #ffad46 !important;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="bg-warning text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="fas fa-exclamation-triangle fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Menunggu Verifikasi</h5>
                        <p class="mb-0 small text-muted">Data atlet ini belum diverifikasi oleh Admin. Data mungkin belum tampil di laporan resmi.</p>
                    </div>
                </div>
                
                @if(auth()->user()->hasRole(['admin', 'super-admin']))
                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.verifikasi.update', ['type' => 'atlet', 'id' => $atlet->id]) }}" method="POST">
                            @csrf <input type="hidden" name="action" value="verify">
                            <button type="submit" class="btn btn-success btn-sm fw-bold px-3 shadow-sm">
                                <i class="fa fa-check me-1"></i> Setujui
                            </button>
                        </form>
                        <button type="button" class="btn btn-danger btn-sm fw-bold px-3 shadow-sm" 
                            onclick="promptTolak('{{ route('admin.verifikasi.update', ['type' => 'atlet', 'id' => $atlet->id]) }}')">
                            <i class="fa fa-times me-1"></i> Tolak
                        </button>
                    </div>
                @endif
            </div>
        </div>
        
    @elseif($atlet->status_verifikasi == 'rejected')
    
        <div class="alert alert-danger shadow-sm border-0 mb-4" style="border-left: 5px solid #f25961 !important;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="bg-danger text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="fas fa-times-circle fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Data Ditolak</h5>
                        <p class="mb-0 text-danger">
                            <strong>Alasan Penolakan:</strong> "{{ $atlet->catatan_verifikasi }}"
                        </p>
                        <p class="mb-0 small text-muted mt-1">Silakan Edit data ini untuk memperbaiki dan mengajukan ulang.</p>
                    </div>
                </div>
                <div class="ms-auto">
                    <a href="{{ route('admin.atlet.edit', $atlet->id) }}" class="btn btn-warning btn-sm fw-bold text-dark shadow-sm">
                        <i class="fa fa-edit me-1"></i> Perbaiki Data
                    </a>
                </div>
            </div>
        </div>
    @endif

    @include('admin.atlet._edit_header', ['readonly' => true])

    <div class="card mb-4 border-0 shadow-sm" style="border-radius: 8px;">
        <div class="card-body p-3">
            
            <div class="d-flex justify-content-end mb-3">
                <div class="d-flex align-items-center text-muted bg-light px-3 py-2 rounded small shadow-sm w-100 w-md-auto justify-content-center">
                    <i class="fas fa-info-circle me-2 text-primary"></i>
                    <span class="fw-bold mb-0 text-truncate">Mode Lihat: {{ $atlet->nama_lengkap }}</span>
                </div>
            </div>

            <ul class="nav nav-pills nav-secondary menu-dinamis-wrapper">
                <li class="nav-item menu-dinamis-item">
                    <a class="nav-link {{ $activeTab == 'grafik' ? 'active' : '' }} fw-bold menu-dinamis-link" 
                       href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'grafik']) }}">
                        <i class="fas fa-chart-line"></i> <span>Grafik</span>
                    </a>
                </li>

                <li class="nav-item menu-dinamis-item">
                    <a class="nav-link {{ in_array($activeTab, ['profil', 'biodata', 'alamat']) ? 'active' : '' }} fw-bold menu-dinamis-link" 
                       href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'profil']) }}">
                        <i class="fas fa-user-edit"></i> <span>Profil</span>
                    </a>
                </li>

                <li class="nav-item menu-dinamis-item">
                    <a class="nav-link {{ $activeTab == 'dokumen' ? 'active' : '' }} fw-bold menu-dinamis-link" 
                       href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'dokumen']) }}">
                        <i class="fas fa-file-alt"></i> <span>Dokumen</span>
                    </a>
                </li>

                <li class="nav-item menu-dinamis-item">
                    <a class="nav-link {{ $activeTab == 'prestasi' ? 'active' : '' }} fw-bold menu-dinamis-link" 
                       href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'prestasi']) }}">
                        <i class="fas fa-trophy"></i> <span>Prestasi</span>
                    </a>
                </li>

                <li class="nav-item menu-dinamis-item">
                    <a class="nav-link {{ $activeTab == 'fisikumum' ? 'active' : '' }} fw-bold menu-dinamis-link" 
                       href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'fisikumum']) }}">
                        <i class="fas fa-heartbeat"></i> <span>Fisik Umum</span>
                    </a>
                </li>

                <li class="nav-item menu-dinamis-item">
                    <a class="nav-link {{ $activeTab == 'kecabangan' ? 'active' : '' }} fw-bold menu-dinamis-link" 
                       href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'kecabangan']) }}">
                        <i class="fa fa-flag-checkered"></i> <span>Fisik Cabor</span>
                    </a>
                </li>

                <li class="nav-item menu-dinamis-item">
                    <a class="nav-link {{ $activeTab == 'keterampilan' ? 'active' : '' }} fw-bold menu-dinamis-link" 
                       href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'keterampilan']) }}">
                        <i class="fas fa-bullseye"></i> <span>Keterampilan</span>
                    </a>
                </li>

                <li class="nav-item menu-dinamis-item">
                    <a class="nav-link {{ $activeTab == 'kesehatan' ? 'active' : '' }} fw-bold text-danger menu-dinamis-link" 
                       href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'kesehatan']) }}">
                        <i class="fas fa-stethoscope"></i> <span>Kesehatan</span>
                    </a>
                </li>

                <li class="nav-item menu-dinamis-item">
                    <a class="nav-link {{ $activeTab == 'psikologi' ? 'active' : '' }} fw-bold text-info menu-dinamis-link" 
                       href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'psikologi']) }}">
                        <i class="fas fa-brain"></i> <span>Psikologi</span>
                    </a>
                </li>

                <li class="nav-item menu-dinamis-item">
                    <a class="nav-link {{ $activeTab == 'headtohead' ? 'active' : '' }} fw-bold text-success menu-dinamis-link" 
                       href="{{ route('admin.atlet.show', ['atlet' => $atlet->id, 'tab' => 'headtohead']) }}">
                        <i class="fas fa-people-arrows"></i> <span>Head to Head</span>
                    </a>
                </li>
            </ul>

        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            
            @php
                // ==========================================================
                // BYPASS ERROR DARI CONTROLLER: Memaksa file yang benar 
                // jika sedang membuka tab Head To Head
                // ==========================================================
                if ($activeTab == 'headtohead') {
                    $tabView = 'admin.atlet.headtohead.index';
                }
            @endphp

            @if(view()->exists($tabView))
                <div class="fade-in-animation">
                    @include($tabView)
                </div>
            @else
                <div class="alert alert-danger shadow-sm border-0">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-bug fa-2x me-3"></i>
                        <div>
                            <h5 class="fw-bold mb-1">View Tidak Ditemukan</h5>
                            <p class="mb-0">File view <strong>{{ $tabView }}</strong> belum dibuat. Silakan buat file wrapper tersebut di folder <code>resources/views/admin/atlet/</code>.</p>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

<script>
    function promptTolak(url) {
        let catatan = prompt("Masukkan alasan penolakan (Wajib diisi):", "Data tidak lengkap/sesuai");

        if (catatan != null && catatan.trim() !== "") {
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = url;

            let csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);

            let actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'reject';
            form.appendChild(actionInput);

            let noteInput = document.createElement('input');
            noteInput.type = 'hidden';
            noteInput.name = 'catatan';
            noteInput.value = catatan;
            form.appendChild(noteInput);

            document.body.appendChild(form);
            form.submit();
        } else if (catatan !== null) {
            alert("Alasan penolakan tidak boleh kosong!");
        }
    }
</script>
@endsection