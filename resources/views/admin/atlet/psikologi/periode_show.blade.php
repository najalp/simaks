{{-- resources/views/admin/atlet/psikologi/periode_show.blade.php --}}
@extends('layouts.admin')
@section('title', 'Input Hasil Rekam Psikologi')

@section('content')
@php
    $isReadonly = auth()->user()->hasRole('atlet');
@endphp
<div class="page-inner">
    
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">{{ $isReadonly ? 'Rapor Psikologi' : 'Input Hasil Rekam Psikologi' }}</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.atlet.index') }}">Data Atlet</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item">
                <a href="{{ route('admin.atlet.edit', $atlet->id) }}?tab=psikologi">Edit Atlet</a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">{{ $isReadonly ? 'Lihat Rapor' : 'Input Rekam Psikologi' }}</a></li>
        </ul>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card card-profile card-secondary border-0 shadow-sm" style="border-radius: 8px;">
                <div class="card-header position-relative" style="background-image: url('{{ asset('admin/assets/img/blogpost.jpg') }}'); background-size: cover; background-position: center; height: 180px; border-radius: 8px 8px 0 0;">
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3); border-radius: 8px 8px 0 0;"></div>
                    <div class="position-absolute" style="bottom: -50px; left: 40px; z-index: 10;">
                        <div style="width: 130px; height: 130px;">
                            @if($atlet->foto)
                                <img src="{{ asset('storage/'.$atlet->foto) }}" alt="Foto" class="rounded-circle border-4 border-white shadow bg-white" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <img src="https://placehold.co/400x400/EFEFEF/AAAAAA?text=Foto" alt="Foto" class="rounded-circle border-4 border-white shadow bg-white" style="width: 100%; height: 100%; object-fit: cover;">
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body bg-white pt-0 px-4 pb-3" style="border-radius: 0 0 8px 8px;">
                    <div class="d-flex align-items-center justify-content-between flex-wrap" style="margin-top: 15px; margin-left: 140px;">
                        <div>
                            <h4 class="fw-bold mb-0 text-dark">
                                {{ $atlet->nama_lengkap }} 
                                @if(strtolower($atlet->gender) == 'putra')
                                    <i class="fas fa-mars text-primary ms-2"></i>
                                @else
                                    <i class="fas fa-venus text-danger ms-2"></i>
                                @endif
                            </h4>
                            <div class="text-muted small mt-1">
                                <i class="fas fa-calendar-alt me-1 text-info"></i> 
                                Tanggal Periksa: <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($periode->tanggal_tes)->translatedFormat('d F Y') }}</span>
                            </div>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <a href="{{ route('admin.atlet.edit', $atlet->id) }}?tab=psikologi" class="btn btn-secondary shadow-sm">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.atlet.psikologi.storeNilai', [$atlet->id, $periode->id]) }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-12 col-md-4 mb-4">
                <div class="card card-secondary h-100">
                    <div class="card-body skew-shadow d-flex flex-column justify-content-between">
                        <div>
                            <h1 class="fw-bold mb-1" id="display-total">{{ $periode->total_skor ?? 0 }}</h1>
                            <h5 class="op-8 mb-0">Total Skor Aspek</h5>
                            <input type="hidden" name="total_skor" id="input-total" value="{{ $periode->total_skor }}">
                        </div>
                        <div class="pull-right mt-3 text-end">
                            <h3 class="fw-bold op-8 mb-0"><i class="fas fa-calculator"></i></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4 mb-4">
                <div class="card card-info bg-info-gradient h-100">
                    <div class="card-body bubble-shadow d-flex flex-column justify-content-between">
                        <div>
                            <h1 class="fw-bold mb-1" id="display-persen">{{ $periode->persentase ?? 0 }}%</h1>
                            <h5 class="op-8 mb-0">Persentase Akhir</h5>
                            <input type="hidden" name="persentase" id="input-persen" value="{{ $periode->persentase }}">
                        </div>
                        <div class="pull-right mt-3 text-end">
                            <h3 class="fw-bold op-8 mb-0"><i class="fas fa-chart-pie"></i></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4 mb-4">
                <div class="card card-success bg-success-gradient h-100" id="card-rekomendasi">
                    <div class="card-body curves-shadow d-flex flex-column justify-content-between">
                        <div>
                            <h2 class="fw-bold mb-1 text-white lh-sm" id="display-rekomendasi" style="min-height: 40px;">
                                {{ $periode->rekomendasi ?? 'Belum Lengkap' }}
                            </h2>
                            <h5 class="op-8 mb-0 text-white" id="title-rekomendasi">Rekomendasi Sistem</h5>
                            <input type="hidden" name="rekomendasi" id="input-rekomendasi" value="{{ $periode->rekomendasi }}">
                        </div>
                        <div class="pull-right mt-3 text-end">
                            <h3 class="fw-bold op-8 mb-0 text-white" id="icon-rekomendasi"><i class="fas fa-clipboard-check"></i></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="alert alert-info small py-2 mb-4">
            <i class="fas fa-info-circle me-2"></i> Sistem akan mengalkulasi total persentase dan rekomendasi kelayakan secara otomatis berdasarkan nilai yang diisi.
        </div>

        @forelse($kategori as $kat)
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 8px; overflow: hidden;">
                <div class="card-header bg-info text-white py-3 d-flex align-items-center">
                    <h5 class="fw-bold mb-0"><i class="fas fa-brain me-2"></i>{{ $kat->nama_kategori }} (Skala 1 - 4)</h5>
                </div>
                <div class="card-body bg-light pt-4">
                    <div class="row">
                        @foreach($kat->items as $item)
                            @php
                                $valObj = $existing[$item->id] ?? null;
                                $nilai = $valObj ? $valObj->hasil : '';
                            @endphp
                            
                            <div class="col-lg-6 mb-4">
                                <div class="bg-white p-3 border rounded shadow-sm h-100 d-flex align-items-center" style="border-left: 5px solid #17a2b8 !important;">
                                    <div class="flex-grow-1 pe-3">
                                        <label class="fw-bold text-dark mb-2 d-block" style="font-size: 1.05rem;">{{ $item->nama_item }}</label>
                                        <select name="values[{{ $item->id }}][hasil]" class="form-select form-select-sm border-info psi-input" required {{ $isReadonly ? 'disabled' : '' }}>
                                            <option value="">-- Pilih Nilai --</option>
                                            <option value="1" {{ $nilai == '1' ? 'selected' : '' }}>1 - Kurang</option>
                                            <option value="2" {{ $nilai == '2' ? 'selected' : '' }}>2 - Cukup</option>
                                            <option value="3" {{ $nilai == '3' ? 'selected' : '' }}>3 - Cukup Baik</option>
                                            <option value="4" {{ $nilai == '4' ? 'selected' : '' }}>4 - Baik</option>
                                        </select>
                                    </div>
                                    <div class="text-center" style="min-width: 75px;">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 55px; height: 55px; border: 2px solid #17a2b8;">
                                            <h3 class="mb-0 fw-bold text-info psi-display-score">{{ $nilai ?: '0' }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-warning border-0 shadow-sm text-center py-4">
                <i class="fas fa-exclamation-triangle fa-2x mb-3 d-block"></i>
                Belum ada Master Data Kategori Tes Psikologi yang dikonfigurasi.
            </div>
        @endforelse

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 8px; overflow: hidden; border-left: 5px solid #343a40 !important;">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 1px;">
                    <i class="fas fa-file-signature me-2"></i>Catatan Kualitatif Psikolog
                </h6>
            </div>
            <div class="card-body bg-light">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold mb-2 text-success"><i class="fas fa-plus-circle me-1"></i>Kelebihan Atlet</label>
                        <textarea name="kelebihan" class="form-control shadow-sm border-0" rows="5" placeholder="Misal: Tingkat motivasi tinggi..." {{ $isReadonly ? 'readonly tabindex="-1"' : '' }}>{{ $periode->kelebihan }}</textarea>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold mb-2 text-danger"><i class="fas fa-minus-circle me-1"></i>Kekurangan Atlet</label>
                        <textarea name="kekurangan" class="form-control shadow-sm border-0" rows="5" placeholder="Misal: Mudah terdistraksi..." {{ $isReadonly ? 'readonly tabindex="-1"' : '' }}>{{ $periode->kekurangan }}</textarea>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold mb-2 text-info"><i class="fas fa-lightbulb me-1"></i>Saran Pengembangan</label>
                        <textarea name="saran_pengembangan" class="form-control shadow-sm border-0" rows="5" placeholder="Misal: Perlu latihan mental imagery..." {{ $isReadonly ? 'readonly tabindex="-1"' : '' }}>{{ $periode->saran_pengembangan }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        @if(!$isReadonly)
        <div class="card border-0 mb-5 sticky-bottom bg-white p-3 shadow" style="bottom: 20px; border-radius: 12px; z-index: 1000;">
            <div class="d-flex justify-content-between align-items-center">
                <div class="small text-muted d-none d-md-block">
                    <i class="fas fa-info-circle me-1 text-info"></i> Pastikan semua nilai dan catatan evaluasi telah diisi.
                </div>
                <button type="submit" class="btn btn-info  fw-bold px-5 shadow text-white">
                    <i class="fas fa-save me-2"></i>Simpan
                </button>
            </div>
        </div>
        @endif
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.psi-input');
    
    const totalItems = inputs.length; 
    const maxScore = totalItems * 4; 

    function calculatePsychology() {
        let total = 0;
        let filledCount = 0;

        inputs.forEach(input => {
            let val = parseInt(input.value);
            let displayScore = input.closest('.d-flex').querySelector('.psi-display-score');
            
            if(!isNaN(val)) {
                total += val;
                filledCount++;
                displayScore.innerText = val;
            } else {
                displayScore.innerText = '0';
            }
        });

        document.getElementById('display-total').innerText = total;
        document.getElementById('input-total').value = total;

        let percentage = 0;
        if(maxScore > 0) {
            percentage = (total / maxScore) * 100;
        }
        
        let displayPersenText = Number.isInteger(percentage) ? percentage : percentage.toFixed(1);
        document.getElementById('display-persen').innerText = displayPersenText + '%';
        document.getElementById('input-persen').value = percentage.toFixed(2);

        let rekomendasi = "Belum Lengkap";
        let cardClass = "card card-danger bg-danger-gradient h-100"; 
        let textColorClass = "text-white";

        if(filledCount === totalItems && totalItems > 0) {
            if (percentage >= 80) {
                rekomendasi = "Optimal";
                cardClass = "card card-success bg-success-gradient h-100";
                textColorClass = "text-white";
            } else if (percentage >= 60) {
                rekomendasi = "Butuh Pengembangan";
                cardClass = "card card-warning bg-warning-gradient h-100";
                textColorClass = "text-dark"; 
            } else {
                rekomendasi = "Tidak Optimal";
                cardClass = "card card-danger bg-danger-gradient h-100";
                textColorClass = "text-white";
            }
        }

        let rCard = document.getElementById('card-rekomendasi');
        rCard.className = cardClass;
        
        let titleH2 = document.getElementById('display-rekomendasi');
        titleH2.innerText = rekomendasi;
        titleH2.className = `fw-bold mb-1 lh-sm ${textColorClass}`;
        
        document.getElementById('title-rekomendasi').className = `op-8 mb-0 ${textColorClass}`;
        document.getElementById('icon-rekomendasi').className = `fw-bold op-8 mb-0 ${textColorClass}`;

        document.getElementById('input-rekomendasi').value = rekomendasi;
    }

    inputs.forEach(input => {
        input.addEventListener('change', calculatePsychology);
    });

    calculatePsychology();
});
</script>
@endsection