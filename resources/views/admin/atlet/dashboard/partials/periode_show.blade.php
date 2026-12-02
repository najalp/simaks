{{-- resources/views/admin/atlet/partials/dashboard/periode_show.blade.php --}}
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.atlet.index') }}">Atlet</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.atlet.show', $atlet->id) }}">{{ $atlet->nama }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.atlet.hasiltes.index', $atlet->id) }}">Hasil Tes</a></li>
                    <li class="breadcrumb-item active">Detail Periode</li>
                </ol>
            </nav>
            <h2 class="mb-0">Detail Hasil Tes</h2>
        </div>
        <div>
            <a href="{{ route('admin.atlet.hasiltes.index', $atlet->id) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-2">
                        <i class="fas fa-calendar-alt text-primary"></i>
                        Periode Tes: {{ \Carbon\Carbon::parse($periode->tanggal_tes)->format('d F Y') }}
                    </h5>
                    @if($periode->catatan)
                        <p class="text-muted mb-0">
                            <i class="fas fa-sticky-note"></i>
                            {{ $periode->catatan }}
                        </p>
                    @endif
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadDokumenModal">
                            <i class="fas fa-upload"></i> Upload Dokumen
                        </button>
                        <button type="button" class="btn btn-success" onclick="document.getElementById('formSimpanNilai').submit()">
                            <i class="fas fa-save"></i> Simpan Semua
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <form id="formSimpanNilai" action="{{ route('admin.atlet.hasiltes.storeNilai', [$atlet->id, $periode->id]) }}" method="POST">
        @csrf
        @foreach($kategori as $kat)
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-folder-open text-primary"></i>
                        {{ $kat->nama_kategori }}
                    </h5>
                </div>
                <div class="card-body">
                    @if($kat->jenis->count() > 0)
                        @foreach($kat->jenis as $jenis)
                            @if($jenis->items->count() > 0)
                                <div class="jenis-section mb-4">
                                    <h6 class="text-muted mb-3 pb-2 border-bottom">
                                        <i class="fas fa-tags"></i>
                                        {{ $jenis->nama_jenis }}
                                    </h6>
                                    
                                    <div class="row g-3">
                                        @foreach($jenis->items as $item)
                                            @php
                                                $existingData = $existing->get($item->id);
                                                $tipeNilai = $existingData ? $existingData->tipe_nilai : 'number';
                                            @endphp
                                            
                                            <div class="col-md-6">
                                                <div class="item-card">
                                                    <div class="item-header">
                                                        <label class="form-label fw-semibold mb-2">
                                                            {{ $item->nama_item }}
                                                        </label>
                                                        @if($item->deskripsi)
                                                            <small class="text-muted d-block mb-2">{{ $item->deskripsi }}</small>
                                                        @endif
                                                    </div>
                                                    
                                                    <div class="item-body">
                                                        <div class="mb-2">
                                                            <div class="btn-group btn-group-sm" role="group">
                                                                <input type="radio" 
                                                                       class="btn-check" 
                                                                       name="values[{{ $item->id }}][tipe]" 
                                                                       id="tipe_number_{{ $item->id }}" 
                                                                       value="number"
                                                                       {{ $tipeNilai === 'number' ? 'checked' : '' }}
                                                                       onchange="toggleInputType({{ $item->id }}, 'number')">
                                                                <label class="btn btn-outline-primary" for="tipe_number_{{ $item->id }}">
                                                                    <i class="fas fa-hashtag"></i> Angka
                                                                </label>
                                                                
                                                                <input type="radio" 
                                                                       class="btn-check" 
                                                                       name="values[{{ $item->id }}][tipe]" 
                                                                       id="tipe_text_{{ $item->id }}" 
                                                                       value="text"
                                                                       {{ $tipeNilai === 'text' ? 'checked' : '' }}
                                                                       onchange="toggleInputType({{ $item->id }}, 'text')">
                                                                <label class="btn btn-outline-primary" for="tipe_text_{{ $item->id }}">
                                                                    <i class="fas fa-font"></i> Teks
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div id="input_number_{{ $item->id }}" class="input-group mb-2" style="display: {{ $tipeNilai === 'number' ? 'flex' : 'none' }}">
                                                            <input type="text" 
                                                                   class="form-control" 
                                                                   name="values[{{ $item->id }}][value]"
                                                                   value="{{ $existingData && $tipeNilai === 'number' ? $existingData->nilai : '' }}"
                                                                   placeholder="Masukkan nilai">
                                                            <input type="text" 
                                                                   class="form-control" 
                                                                   name="values[{{ $item->id }}][satuan]"
                                                                   value="{{ $existingData && $tipeNilai === 'number' ? $existingData->satuan : $item->satuan_default }}"
                                                                   placeholder="Satuan"
                                                                   style="max-width: 120px;">
                                                        </div>
                                                        <div id="input_text_{{ $item->id }}" style="display: {{ $tipeNilai === 'text' ? 'block' : 'none' }}">
                                                            <input type="text" 
                                                                   class="form-control mb-2" 
                                                                   name="values[{{ $item->id }}][value]"
                                                                   value="{{ $existingData && $tipeNilai === 'text' ? $existingData->nilai : '' }}"
                                                                   placeholder="Masukkan teks">
                                                        </div>
                                                        <textarea class="form-control form-control-sm" 
                                                                  name="values[{{ $item->id }}][catatan]"
                                                                  rows="2"
                                                                  placeholder="Catatan (opsional)">{{ $existingData ? $existingData->catatan : '' }}</textarea>
                                                    </div>
                                                    @if($existingData)
                                                        <div class="item-footer">
                                                            <small class="text-muted">
                                                                <i class="fas fa-check-circle text-success"></i>
                                                                Terakhir diupdate: {{ $existingData->updated_at->format('d/m/Y H:i') }}
                                                            </small>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @else
                        <p class="text-muted">Tidak ada item tes untuk kategori ini.</p>
                    @endif
                </div>
            </div>
        @endforeach
    </form>
    @if($dokumen->count() > 0)
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-file-alt text-primary"></i>
                    Dokumen Terlampir
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($dokumen as $dok)
                        <div class="col-md-4">
                            <div class="dokumen-card">
                                <div class="dokumen-icon">
                                    @if(in_array(pathinfo($dok->nama_file, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                                        <i class="fas fa-image text-success"></i>
                                    @else
                                        <i class="fas fa-file-pdf text-danger"></i>
                                    @endif
                                </div>
                                <div class="dokumen-info">
                                    <h6 class="mb-1">{{ $dok->nama_file }}</h6>
                                    <small class="text-muted d-block">{{ $dok->kategori->nama_kategori ?? 'Kategori' }}</small>
                                    @if($dok->keterangan)
                                        <small class="text-muted d-block">{{ $dok->keterangan }}</small>
                                    @endif
                                </div>
                                <div class="dokumen-actions">
                                    <a href="{{ Storage::url($dok->file_path) }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.atlet.hasiltes.destroyDokumen', [$atlet->id, $periode->id, $dok->id]) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus dokumen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
<div class="modal fade" id="uploadDokumenModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.atlet.hasiltes.uploadDokumen', [$atlet->id, $periode->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Upload Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File Dokumen <span class="text-danger">*</span></label>
                        <input type="file" name="dokumen" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">Format: PDF, JPG, PNG (Max: 10MB)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.item-card {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1rem;
    transition: all 0.3s ease;
}

.item-card:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-color: #007bff;
}

.item-header {
    margin-bottom: 0.75rem;
}

.item-body {
    margin-bottom: 0.5rem;
}

.item-footer {
    padding-top: 0.5rem;
    border-top: 1px solid #dee2e6;
    margin-top: 0.75rem;
}

.jenis-section {
    padding-bottom: 1rem;
}

.jenis-section:last-child {
    padding-bottom: 0;
    margin-bottom: 0 !important;
}

.dokumen-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.dokumen-card:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.dokumen-icon {
    font-size: 2rem;
    flex-shrink: 0;
}

.dokumen-info {
    flex: 1;
    min-width: 0;
}

.dokumen-info h6 {
    margin: 0;
    font-size: 0.9rem;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.dokumen-actions {
    display: flex;
    gap: 0.5rem;
    flex-shrink: 0;
}

.btn-group-sm .btn {
    font-size: 0.8rem;
}
</style>

<script>
function toggleInputType(itemId, tipe) {
    const numberDiv = document.getElementById(`input_number_${itemId}`);
    const textDiv = document.getElementById(`input_text_${itemId}`);
    
    if (tipe === 'number') {
        numberDiv.style.display = 'flex';
        textDiv.style.display = 'none';
        textDiv.querySelector('input').value = '';
    } else {
        numberDiv.style.display = 'none';
        textDiv.style.display = 'block';
        numberDiv.querySelectorAll('input').forEach(input => input.value = '');
    }
}
</script>
@endsection