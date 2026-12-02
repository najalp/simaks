{{-- resources/views/admin/atlet/kesehatan/periode_show.blade.php --}}
@extends('layouts.admin')
@section('title', 'Input Hasil Rekam Medis')

@section('content')
@php
    $isReadonly = auth()->user()->hasRole('atlet');
@endphp
<div class="page-inner">
    
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">{{ $isReadonly ? 'Rapor Kesehatan Medis' : 'Input Hasil Rekam Medis (Kesehatan)' }}</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.atlet.index') }}">Data Atlet</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item">
                <a href="{{ route('admin.atlet.edit', $atlet->id) }}?tab=kesehatan">Edit Atlet</a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">{{ $isReadonly ? 'Rapor' : 'Input Rekam Medis' }}</a></li>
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
                                <i class="fas fa-calendar-alt me-1 text-danger"></i> 
                                Periksa: <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($periode->tanggal_tes)->translatedFormat('d F Y') }}</span>
                            </div>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <a href="{{ route('admin.atlet.edit', $atlet->id) }}?tab=kesehatan" class="btn btn-secondary btn-sm shadow-sm">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.atlet.kesehatan.storeNilai', [$atlet->id, $periode->id]) }}" method="POST">
        @csrf
        
        @forelse($kategori as $kat)
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-danger text-white py-3">
                    <h6 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 1px;"><i class="fas fa-folder-open me-2"></i>{{ $kat->nama_kategori }}</h6>
                </div>
                <div class="card-body bg-light">
                    <div class="row">
                        @foreach($kat->items as $item)
                            @php
                                $namaParam = strtolower($item->nama_item);
                                $isKhususPutri = str_contains($namaParam, 'haid') || str_contains($namaParam, 'keputihan') || str_contains($namaParam, 'datang bulan');
                                $skipForMale = $isKhususPutri && strtolower($atlet->gender) === 'putra';
                                
                                $isBmi = str_contains($namaParam, 'bmi') || str_contains($namaParam, 'body mass');
                            @endphp

                            @if($skipForMale)
                                <input type="hidden" name="values[{{ $item->id }}][hasil]" value="">
                                <input type="hidden" name="values[{{ $item->id }}][catatan]" value="">
                            @else
                                @php
                                    $valObj = $existing[$item->id] ?? null;
                                    $nilaiHasil = $valObj ? $valObj->hasil : '';
                                    $nilaiCatatan = $valObj ? $valObj->catatan : '';

                                    $hasDropdownOptions = false;
                                    $dropdownOptions = [];
                                    if ($item->tipe_input == 'text' && !empty($item->auto_logic)) {
                                        $decodedLogic = json_decode($item->auto_logic, true);
                                        if (json_last_error() === JSON_ERROR_NONE && is_array($decodedLogic)) {
                                            $hasDropdownOptions = true;
                                            foreach($decodedLogic as $key => $value) {
                                                if(strtolower($key) !== 'default') $dropdownOptions[] = ucfirst(strtolower($key));
                                            }
                                        }
                                    }
                                @endphp
                                
                                <div class="col-lg-6 mb-4">
                                    <div class="bg-white p-3 border rounded shadow-sm h-100">
                                        <div class="row align-items-start">
                                            <div class="col-md-7 border-end">
                                                <label class="fw-bold text-dark mb-0 d-block">{{ $item->nama_item }}</label>
                                                @if($item->satuan)
                                                    <small class="text-primary fw-bold" style="font-size: 0.75rem;">{{ $item->satuan }}</small>
                                                @endif
                                                
                                                <div class="mt-2">
                                                    @if($hasDropdownOptions)
                                                        <select name="values[{{ $item->id }}][hasil]" 
                                                                class="form-select form-select-sm health-input border-danger"
                                                                data-target="badge-{{ $item->id }}"
                                                                data-logic="{{ $item->auto_logic }}"
                                                                data-tipe="{{ $item->tipe_input }}"
                                                                data-param="{{ $namaParam }}"
                                                                {{ $isReadonly ? 'disabled' : '' }}>
                                                            <option value="">-- Pilih --</option>
                                                            @foreach($dropdownOptions as $opt)
                                                                <option value="{{ $opt }}" {{ strtolower($nilaiHasil) == strtolower($opt) ? 'selected' : '' }}>{{ $opt }}</option>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        <input type="{{ $item->tipe_input == 'number' ? 'number' : 'text' }}" 
                                                               step="any"
                                                               name="values[{{ $item->id }}][hasil]" 
                                                               class="form-control form-control-sm health-input {{ $isBmi ? 'bg-light text-primary fw-bold' : 'border-danger' }}"
                                                               data-target="badge-{{ $item->id }}"
                                                               data-logic="{{ $item->auto_logic }}"
                                                               data-tipe="{{ $item->tipe_input }}"
                                                               data-param="{{ $namaParam }}" 
                                                               value="{{ $nilaiHasil }}"
                                                               {{ $isBmi || $isReadonly ? 'readonly tabindex="-1"' : '' }}
                                                               placeholder="{{ $isBmi ? 'Terisi Otomatis...' : 'Input hasil...' }}">
                                                    @endif
                                                </div>

                                                <div class="mt-2">
                                                    <input type="text" name="values[{{ $item->id }}][catatan]" 
                                                           class="form-control form-control-sm border-0 bg-light" 
                                                           value="{{ $nilaiCatatan }}"
                                                           placeholder="Catatan tambahan (jika ada)..." 
                                                           style="font-size: 0.8rem;"
                                                           {{ $isReadonly ? 'readonly tabindex="-1"' : '' }}>
                                                </div>
                                            </div>

                                            <div class="col-md-5 d-flex flex-column justify-content-center text-center pt-3 pt-md-0" style="min-height: 100px;">
                                                <small class="text-muted d-block mb-2" style="font-size: 0.7rem;">Auto-Interpretasi:</small>
                                                <div id="badge-{{ $item->id }}" class="badge bg-light text-muted border py-3 px-2 w-100" style="white-space: normal; line-height: 1.4; font-size: 0.8rem; border-radius: 8px;">
                                                    Belum ada data
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-warning border-0 shadow-sm text-center py-4">
                <i class="fas fa-exclamation-triangle fa-2x mb-3 d-block"></i>
                Belum ada Master Data Kategori Tes Kesehatan yang dikonfigurasi.
            </div>
        @endforelse

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden; border-left: 5px solid #28a745 !important;">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0 text-success text-uppercase" style="letter-spacing: 1px;">
                    <i class="fas fa-stethoscope me-2"></i>Kesimpulan Medis Akhir
                </h6>
            </div>
            <div class="card-body bg-light">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold text-dark mb-2">Rekomendasi Atlet</label>
                        <select name="rekomendasi" class="form-select border-success shadow-sm" required {{ $isReadonly ? 'disabled' : '' }}>
                            <option value="">-- Pilih Rekomendasi --</option>
                            <option value="Sehat" {{ $periode->rekomendasi == 'Sehat' ? 'selected' : '' }}>
                                ✓ Sehat (Layak Bertanding)
                            </option>
                            <option value="Sehat Dengan Catatan" {{ $periode->rekomendasi == 'Sehat Dengan Catatan' ? 'selected' : '' }}>
                                ⚠ Sehat Dengan Catatan Khusus
                            </option>
                            <option value="Tidak Sehat Untuk Sementara Waktu" {{ $periode->rekomendasi == 'Tidak Sehat Untuk Sementara Waktu' ? 'selected' : '' }}>
                                ✕ Tidak Sehat Untuk Sementara Waktu
                            </option>
                        </select>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="fw-bold text-dark mb-2">Anjuran / Tindak Lanjut Medis</label>
                        <textarea name="anjuran" class="form-control border-success shadow-sm" rows="3" placeholder="Tuliskan anjuran dokter, rujukan, atau resep obat di sini..." {{ $isReadonly ? 'readonly tabindex="-1"' : '' }}>{{ $periode->anjuran }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        @if(!$isReadonly)
        <div class="card border-0 mb-5 sticky-bottom bg-white p-3 shadow" style="bottom: 20px; border-radius: 12px; z-index: 1000;">
            <div class="d-flex justify-content-between align-items-center">
                <div class="small text-muted d-none d-md-block">
                    <i class="fas fa-info-circle me-1 text-danger"></i> Pastikan semua data dan kesimpulan sudah terisi dengan benar.
                </div>
                <button type="submit" class="btn btn-danger fw-bold px-5 shadow">
                    <i class="fas fa-save me-2"></i>Simpan
                </button>
            </div>
        </div>
        @endif
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.health-input');
    
    inputs.forEach(input => {
        interpretHealthData(input);
        
        input.addEventListener('keyup', function() { 
            interpretHealthData(this); 
            calculateBMI(); 
        });
        
        input.addEventListener('change', function() { 
            interpretHealthData(this); 
            calculateBMI(); 
        });
    });

    function calculateBMI() {
        let heightInput = document.querySelector('input[data-param*="tinggi"]');
        let weightInput = document.querySelector('input[data-param*="berat"]');
        let bmiInput = document.querySelector('input[data-param*="bmi"]');

        if (heightInput && weightInput && bmiInput) {
            let h = parseFloat(heightInput.value); 
            let w = parseFloat(weightInput.value); 

            if (!isNaN(h) && !isNaN(w) && h > 0 && w > 0) {
                
                let heightInMeters = h;
                if (h > 3) { 
                    heightInMeters = h / 100; 
                }

                let bmi = w / (heightInMeters * heightInMeters);
                
                bmiInput.value = bmi.toFixed(2);
                
                interpretHealthData(bmiInput);
            } else {
                if(bmiInput.value !== "") {
                    bmiInput.value = "";
                    interpretHealthData(bmiInput);
                }
            }
        }
    }

    function getBadgeStyle(interpretText) {
        let text = interpretText.toLowerCase();
        if (text.includes('aman') || text.includes('normal') || text.includes('baik') || 
            text.includes('fit') || text.includes('sehat') || text.includes('tanpa keluhan') || 
            text.includes('optimal') || text.includes('sempurna')) {
            return { bg: 'bg-success', text: 'text-white' };
        } else if (text.includes('waspada') || text.includes('observasi') || text.includes('perhatian') || 
                 text.includes('ringan') || text.includes('sedang') || text.includes('ambang') || 
                 text.includes('mendekati') || text.includes('toleransi') || text.includes('pantauan') || 
                 text.includes('evaluasi')) {
            return { bg: 'bg-warning', text: 'text-dark' };
        } else {
            return { bg: 'bg-danger', text: 'text-white' };
        }
    }

    function interpretHealthData(inputElement) {
        let value = inputElement.value.trim();
        let targetId = inputElement.getAttribute('data-target');
        let targetBadge = document.getElementById(targetId);
        let rawLogic = inputElement.getAttribute('data-logic');
        let tipeInput = inputElement.getAttribute('data-tipe');

        if (value === "") {
            setMenu(targetBadge, "Belum ada data", "bg-light", "text-muted");
            return;
        }

        if (!rawLogic || rawLogic === "") {
            setMenu(targetBadge, "Terekam: " + value, "bg-secondary", "text-white");
            return;
        }

        try {
            let rules = JSON.parse(rawLogic);
            let matched = false;
            let finalInterpretText = "";

            if (tipeInput === 'number') {
                let numValue = parseFloat(value);
                if (!isNaN(numValue)) {
                    for (let condition in rules) {
                        if (condition === "default") continue;
                        if (eval(numValue + condition)) {
                            finalInterpretText = rules[condition];
                            matched = true;
                            break;
                        }
                    }
                }
            } else {
                for (let keyword in rules) {
                    if (keyword === "default") continue;
                    if (value.toLowerCase() === keyword.toLowerCase()) {
                        finalInterpretText = rules[keyword];
                        matched = true;
                        break;
                    }
                }
            }

            if (matched) {
                let style = getBadgeStyle(finalInterpretText);
                setMenu(targetBadge, finalInterpretText, style.bg, style.text);
            } else {
                if(rules['default']) {
                    let style = getBadgeStyle(rules['default']);
                    setMenu(targetBadge, rules['default'], style.bg, style.text);
                } else {
                    setMenu(targetBadge, "Terekam: " + value, "bg-secondary", "text-white");
                }
            }
        } catch (e) {
            setMenu(targetBadge, "Error Parsing Logic", "bg-dark", "text-warning");
        }
    }

    function setMenu(element, text, bgClass, textClass) {
        element.className = `badge ${bgClass} ${textClass} border w-100 py-3`;
        element.innerHTML = text;
    }
});
</script>
@endsection