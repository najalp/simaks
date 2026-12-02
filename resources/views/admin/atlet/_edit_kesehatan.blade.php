{{-- resources/views/admin/atlet/_edit_kesehatan.blade.php --}}

@php
    $isReadonly = isset($readonly) ? $readonly : auth()->user()->hasRole('atlet'); 
@endphp

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-header bg-white border-bottom py-3">
        <div class="d-flex align-items-center">
            <div class="bg-danger-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-stethoscope text-white fa-lg"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark">Data Tes Kesehatan (Medical Record)</h5>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            
            @if(!$isReadonly)
            <div class="col-md-4 border-end pe-4">
                <h6 class="fw-bold text-danger mb-3"><i class="fas fa-plus-circle me-2"></i>Rekam Medis Baru</h6>
                
                <form action="{{ route('admin.atlet.kesehatan.storePeriode', $atlet->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Tanggal Pemeriksaan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_tes" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Nama Pemeriksa / Dokter</label>
                        <input type="text" name="pemeriksa" class="form-control" placeholder="Contoh: dr. Budi Santoso">
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Keterangan / Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Contoh: MCU Tahap 1 PPLP..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 text-white shadow-sm fw-bold">
                        <i class="fas fa-save me-1"></i> Buat Rekam Medis
                    </button>
                </form>
            </div>
            @endif

            <div class="{{ $isReadonly ? 'col-md-12' : 'col-md-8' }} ps-md-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-history me-2"></i>Riwayat Pemeriksaan</h6>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0 small">
                        <thead class="bg-danger text-white">
                            <tr>
                                <th>Tanggal Tes</th>
                                <th>Pemeriksa</th>
                                <th>Keterangan</th>
                                <th class="text-center" width="20%">{{ $isReadonly ? 'Aksi' : 'Aksi' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($riwayatKesehatan) && count($riwayatKesehatan) > 0)
                                @foreach($riwayatKesehatan as $periode)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($periode->tanggal_tes)->translatedFormat('d F Y') }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $periode->pemeriksa ?? 'Tidak Disebutkan' }}</span>
                                        </td>
                                        <td>
                                            {{ $periode->catatan ?? '-' }}
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <a href="{{ route('admin.atlet.kesehatan.showPeriode', [$atlet->id, $periode->id]) }}" 
                                                   class="btn btn-xs {{ $isReadonly ? 'btn-info text-white' : 'btn-danger' }} shadow-sm"
                                                   title="{{ $isReadonly ? 'Lihat Rapor Medis' : 'Kelola Nilai Medis' }}">
                                                    @if($isReadonly)
                                                        <i class="fas fa-eye me-1"></i> Lihat Data
                                                    @else
                                                        <i class="fas fa-clipboard-list me-1"></i> Kelola Nilai
                                                    @endif
                                                </a>
    
                                                @if(!$isReadonly)
                                                <form action="{{ route('admin.atlet.kesehatan.destroyPeriode', [$atlet->id, $periode->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus rekam medis ini beserta seluruh detail nilainya?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-xs btn-outline-danger shadow-sm" title="Hapus Periode">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted fst-italic">
                                        <div class="mb-3 opacity-25">
                                            <i class="fas fa-file-medical fa-3x"></i>
                                        </div>
                                        Belum ada data rekam medis untuk atlet ini.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>