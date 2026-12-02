{{-- resources/views/admin/atlet/keterampilan/periode_show.blade.php --}}
@extends('layouts.admin')
@section('title', 'Input Nilai Tes Keterampilan Cabor')

@section('content')
@php
    $isReadonly = auth()->user()->hasRole('atlet');
@endphp
<div class="page-inner">
    
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">{{ $isReadonly ? 'Rapor Tes Keterampilan' : 'Input Nilai Tes Keterampilan Cabor' }}</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.atlet.index') }}">Data Atlet</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item">
                <a href="{{ route('admin.atlet.edit', $atlet->id) }}?tab=keterampilan">Edit Atlet</a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">{{ $isReadonly ? 'Rapor' : 'Input Nilai' }}</a></li>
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
                                <img src="{{ asset('storage/'.$atlet->foto) }}" 
                                     alt="Foto Atlet" 
                                     class="rounded-circle border-4 border-white shadow bg-white" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <img src="https://placehold.co/400x400/EFEFEF/AAAAAA?text=Foto+Atlet" 
                                     alt="Foto Atlet" 
                                     class="rounded-circle border-4 border-white shadow bg-white" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card-body bg-white pt-0 px-4 pb-3" style="border-radius: 0 0 8px 8px;">
                    <div class="d-flex align-items-center justify-content-between flex-wrap" style="margin-top: 15px; margin-left: 140px;">
                        
                        <div>
                            <h4 class="fw-bold mb-0 text-dark">{{ $atlet->nama_lengkap }}</h4>
                            <div class="text-muted small mt-1">
                                <span class="badge bg-primary me-2">{{ $periode->cabor->nama_cabor ?? 'Umum' }}</span>
                                <i class="fas fa-calendar-alt me-1 text-warning"></i> 
                                Tanggal Tes: <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($periode->tanggal_tes)->translatedFormat('d F Y') }}</span>
                                
                                @if($periode->catatan)
                                    <span class="mx-2">|</span> 
                                    <i class="fas fa-sticky-note me-1 text-secondary"></i> {{ $periode->catatan }}
                                @endif
                            </div>
                        </div>

                        <div class="mt-2 mt-md-0">
                            <a href="{{ route('admin.atlet.edit', $atlet->id) }}?tab=keterampilan" class="btn btn-secondary shadow-sm">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Profil
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="{{ $isReadonly ? 'col-md-12' : 'col-md-8' }}">
            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-bullseye me-2"></i>Item Tes Keterampilan Cabor: {{ $periode->cabor->nama_cabor ?? 'Umum' }}</h5>
                </div>
                <div class="card-body">
                    
                    <form action="{{ route('admin.atlet.keterampilan.storeNilai', [$atlet->id, $periode->id]) }}" method="POST">
                        @csrf
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="40%">Nama Keterampilan</th>
                                        <th width="25%">Hasil / Nilai</th>
                                        <th width="15%">Satuan</th>
                                        <th width="20%">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($itemsKeterampilan as $item)
                                        @php
                                            $val = $hasilExist[$item->id] ?? null;
                                            $nilai = $val ? $val->nilai : '';
                                            $catatan = $val ? $val->catatan : '';
                                            $satuanMaster = $item->satuan;
                                        @endphp
                                        <tr>
                                            <td>
                                                <span class="fw-bold text-dark">{{ $item->nama_keterampilan }}</span>
                                                @if(empty($satuanMaster))
                                                    <br><small class="text-muted fst-italic" style="font-size: 10px;">(Input Teks/Bebas)</small>
                                                @endif
                                            </td>
                                            <td>
                                                <input type="{{ empty($satuanMaster) ? 'text' : 'number' }}" 
                                                       step="any"
                                                       name="values[{{ $item->id }}][value]" 
                                                       class="form-control"
                                                       value="{{ $nilai }}"
                                                       placeholder="{{ empty($satuanMaster) ? 'Isi hasil...' : '0' }}"
                                                       {{ $isReadonly ? 'readonly tabindex="-1"' : '' }}>
                                            </td>
                                            <td>
                                                <input type="text" 
                                                       name="values[{{ $item->id }}][satuan]" 
                                                       class="form-control text-center {{ empty($satuanMaster) ? 'bg-light' : 'bg-white fw-bold' }}"
                                                       value="{{ $satuanMaster }}" 
                                                       readonly 
                                                       tabindex="-1" 
                                                       placeholder="-">
                                            </td>
                                            <td>
                                                <input type="text" 
                                                       name="values[{{ $item->id }}][catatan]" 
                                                       class="form-control"
                                                       value="{{ $catatan }}"
                                                       placeholder="Opsional"
                                                       {{ $isReadonly ? 'readonly tabindex="-1"' : '' }}>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">Belum ada parameter Tes Keterampilan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if(!$isReadonly && $itemsKeterampilan->count() > 0)
                            <div class="mt-4 text-end">
                                <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm"><i class="fas fa-save me-2"></i>Simpan Hasil Tes</button>
                            </div>
                        @endif
                    </form>

                </div>
            </div>
        </div>

        @if(!$isReadonly)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-3" style="border-radius: 8px;">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-file-upload me-2"></i>Dokumen Keterampilan</h6>
                </div>
                <div class="card-body">
                    
                    <form action="{{ route('admin.atlet.keterampilan.uploadDokumen', [$atlet->id, $periode->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="small fw-bold mb-1">Keterangan Dokumen</label>
                            <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Contoh: Video Teknik / Foto" required>
                        </div>

                        <div class="mb-3">
                            <label class="small fw-bold mb-1">File (PDF/Foto)</label>
                            <input type="file" name="dokumen" class="form-control form-control-sm" required accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <button type="submit" class="btn btn-sm btn-info w-100 text-white">
                            <i class="fas fa-upload me-1"></i> Upload
                        </button>
                    </form>

                    <hr>

                    <h6 class="fw-bold small text-muted mb-2">File Terupload:</h6>
                    <ul class="list-group list-group-flush small">
                        @forelse($periode->dokumen as $doc)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="fw-bold text-decoration-none text-primary">
                                        {{ Str::limit($doc->nama_file, 20) }}
                                    </a>
                                    <div class="text-muted" style="font-size: 10px;">
                                        {{ $doc->keterangan }}
                                    </div>
                                </div>
                                <form action="{{ route('admin.atlet.keterampilan.destroyDokumen', [$atlet->id, $periode->id, $doc->id]) }}" method="POST" onsubmit="return confirm('Hapus file ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-link text-danger p-0"><i class="fas fa-trash"></i></button>
                                </form>
                            </li>
                        @empty
                            <li class="list-group-item px-0 text-center text-muted fst-italic">Belum ada dokumen.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        @else
            @if($periode->dokumen->count() > 0)
            <div class="col-md-12 mt-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-file-pdf me-2"></i>Dokumen Pendukung Tersimpan</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($periode->dokumen as $doc)
                                <div class="col-md-4 mb-3">
                                    <div class="p-3 border rounded shadow-sm bg-light text-center">
                                        <i class="fas fa-file-alt fa-3x text-secondary mb-2"></i><br>
                                        <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="fw-bold text-primary text-truncate d-block">{{ Str::limit($doc->nama_file, 25) }}</a>
                                        <small class="text-muted">{{ $doc->keterangan ?? '-' }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @endif

    </div>
</div>
@endsection