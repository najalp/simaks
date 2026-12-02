{{-- resources/views/admin/kompetitor/_edit_prestasi.blade.php --}}

@php
    $isReadonly = isset($readonly) && $readonly;
@endphp

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-header bg-white border-bottom py-3">
        <div class="d-flex align-items-center">
            <div class="bg-warning-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-trophy text-white fa-lg"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark">Rekam Jejak Prestasi Kompetitor</h5>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            
            @if(!$isReadonly)
            <div class="col-md-4 border-end">
                <h6 class="fw-bold text-primary mb-3"><i class="fas fa-plus-circle me-2"></i>Tambah Prestasi Baru</h6>
                
                <form action="{{ route('admin.kompetitor.prestasi.store', $kompetitor->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Tingkat Kejuaraan</label>
                        <select name="rekam_jejak_kejuaraan_id" id="kategori_kejuaraan" class="form-select form-select-sm" onchange="filterJenisKejuaraan()">
                            <option value="">-- Pilih Tingkat --</option>
                            @foreach($rekamKejuaraans as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kejuaraan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Jenis / Nama Kejuaraan</label>
                        <select name="rekam_jejak_kejuaraan_jenis_id" id="jenis_kejuaraan" class="form-select form-select-sm" disabled onchange="checkManualInput(this)">
                            <option value="">-- Pilih Jenis --</option>
                        </select>
                        <input type="text" name="nama_jenis_manual" id="jenis_manual" class="form-control form-control-sm mt-2 d-none" placeholder="Tulis Nama Kejuaraan...">
                    </div>

                    <hr class="my-3 border-muted opacity-25">

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Nama Event / Pertandingan</label>
                        <input type="text" name="event" class="form-control form-control-sm" required placeholder="Contoh: POPDA 2024">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="fw-bold small mb-1">Tahun</label>
                            <input type="number" name="tahun" class="form-control form-control-sm" required placeholder="YYYY" min="2000" max="{{ date('Y') }}">
                        </div>
                        <div class="col-6">
                            <label class="fw-bold small mb-1">Tempat</label>
                            <input type="text" name="tempat" class="form-control form-control-sm" placeholder="Kota/Negara">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Capaian Prestasi</label>
                        <select name="prestasi" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Capaian --</option>
                            <option value="Juara 1 (Emas)">Juara 1 (Emas)</option>
                            <option value="Juara 2 (Perak)">Juara 2 (Perak)</option>
                            <option value="Juara 3 (Perunggu)">Juara 3 (Perunggu)</option>
                            <option value="Harapan 1">Harapan 1</option>
                            <option value="Harapan 2">Harapan 2</option>
                            <option value="Peserta">Peserta</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Catatan Tambahan</label>
                        <textarea name="catatan" class="form-control form-control-sm" rows="2"></textarea>
                    </div>

                    @php 
                        $firstCaborId = $kompetitor->cabors->first()->id ?? null;
                        $firstNomorId = $kompetitor->nomors->first()->id ?? null;
                        $firstSpesialisId = $kompetitor->spesialisasis->first()->id ?? null;
                    @endphp
                    <input type="hidden" name="cabor_id" value="{{ $firstCaborId }}">
                    <input type="hidden" name="cabor_nomor_id" value="{{ $firstNomorId }}">
                    <input type="hidden" name="cabor_spesialis_id" value="{{ $firstSpesialisId }}">

                    <button type="submit" class="btn btn-warning w-100 text-dark fw-bold shadow-sm">
                        <i class="fas fa-save me-1"></i> Simpan Prestasi
                    </button>
                </form>
            </div>
            @endif

            <div class="{{ $isReadonly ? 'col-md-12' : 'col-md-8' }}">
                <h6 class="fw-bold text-dark mb-3">
                    <i class="fas fa-list-alt me-2"></i>Riwayat Prestasi Tercatat
                </h6>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0 small">
                        <thead class="bg-light text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Event & Kejuaraan</th>
                                <th width="15%">Tahun</th>
                                <th width="20%">Prestasi</th>
                                @if(!$isReadonly)
                                    <th width="10%">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kompetitor->prestasis as $p)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $p->event }}</div>
                                        <div class="small text-muted">
                                            {{ $p->rekamKejuaraan->nama_kejuaraan ?? '-' }} 
                                            @if($p->rekamJenis)
                                                - {{ $p->rekamJenis->nama_jenis }}
                                            @endif
                                        </div>
                                        @if($p->tempat)
                                            <div class="small text-muted"><i class="fas fa-map-marker-alt me-1"></i> {{ $p->tempat }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $p->tahun }}</td>
                                    <td class="text-center">
                                        @if(str_contains(strtolower($p->prestasi), 'emas') || str_contains(strtolower($p->prestasi), '1'))
                                            <span class="badge bg-warning text-dark border border-warning"><i class="fas fa-medal me-1"></i> {{ $p->prestasi }}</span>
                                        @elseif(str_contains(strtolower($p->prestasi), 'perak') || str_contains(strtolower($p->prestasi), '2'))
                                            <span class="badge bg-secondary border border-secondary"><i class="fas fa-medal me-1"></i> {{ $p->prestasi }}</span>
                                        @elseif(str_contains(strtolower($p->prestasi), 'perunggu') || str_contains(strtolower($p->prestasi), '3'))
                                            <span class="badge" style="background-color: #cd7f32;"><i class="fas fa-medal me-1"></i> {{ $p->prestasi }}</span>
                                        @else
                                            <span class="badge bg-light text-dark border">{{ $p->prestasi }}</span>
                                        @endif
                                    </td>
                                    
                                    @if(!$isReadonly)
                                    <td class="text-center">
                                        <form action="{{ route('admin.kompetitor.prestasi.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus prestasi ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isReadonly ? '4' : '5' }}" class="text-center py-4 text-muted fst-italic">
                                        <i class="fas fa-trophy fa-2x mb-2 opacity-25"></i><br>
                                        Belum ada data prestasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if(!$isReadonly)
<script>
    function filterJenisKejuaraan() {
        const id = document.getElementById('kategori_kejuaraan').value;
        const selectJenis = document.getElementById('jenis_kejuaraan');
        
        selectJenis.innerHTML = '<option value="">Loading...</option>';
        selectJenis.disabled = true;

        if(id) {
            fetch(`/admin/ajax/rekam-jenis/${id}`)
                .then(response => response.json())
                .then(data => {
                    selectJenis.innerHTML = '<option value="">-- Pilih Jenis --</option>';
                    data.forEach(item => {
                        let option = document.createElement('option');
                        option.value = item.id;
                        option.text = item.nama_jenis;
                        selectJenis.appendChild(option);
                    });
                    let manualOpt = document.createElement('option');
                    manualOpt.value = 'manual';
                    manualOpt.text = '+ Input Manual (Lainnya)';
                    selectJenis.appendChild(manualOpt);
                    
                    selectJenis.disabled = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    selectJenis.innerHTML = '<option value="">Gagal memuat data</option>';
                });
        } else {
            selectJenis.innerHTML = '<option value="">-- Pilih Tingkat Dulu --</option>';
        }
    }

    function checkManualInput(select) {
        const manualInput = document.getElementById('jenis_manual');
        if(select.value === 'manual') {
            manualInput.classList.remove('d-none');
            manualInput.required = true;
            select.name = ""; 
        } else {
            manualInput.classList.add('d-none');
            manualInput.required = false;
            select.name = "rekam_jejak_kejuaraan_jenis_id"; 
        }
    }
</script>
@endif