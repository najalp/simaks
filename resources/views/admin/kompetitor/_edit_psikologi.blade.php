{{-- resources/views/admin/kompetitor/_edit_psikologi.blade.php --}}

@php
    $isReadonly = $readonly ?? false; 
@endphp

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-header bg-white border-bottom py-3">
        <div class="d-flex align-items-center">
            <div class="bg-info-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-brain text-white fa-lg"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark">Data Tes Psikologi</h5>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            
            @if(!$isReadonly)
            <div class="col-md-4 border-end pe-4">
                <h6 class="fw-bold text-info mb-3"><i class="fas fa-plus-circle me-2"></i>Rekam Psikologi Baru</h6>
                
                <form action="{{ route('admin.kompetitor.psikologi.storePeriode', $kompetitor->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Tanggal Pemeriksaan</label>
                        <input type="date" name="tanggal_tes" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Nama Psikolog / Lembaga Pemeriksa</label>
                        <input type="text" name="pemeriksa" class="form-control" placeholder="Contoh: Dispora DKI Jakarta">
                    </div>

                    <button type="submit" class="btn btn-info w-100 text-white shadow-sm fw-bold mt-2">
                        <i class="fas fa-save me-1"></i> Buat Riwayat Tes
                    </button>
                </form>
            </div>
            @endif

            <div class="{{ $isReadonly ? 'col-md-12' : 'col-md-8' }} ps-md-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-history me-2"></i>Riwayat Pemeriksaan Psikologi</h6>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0 small">
                        <thead class="bg-info text-white">
                            <tr>
                                <th>Tanggal Tes</th>
                                <th>Pemeriksa</th>
                                <th class="text-center">Skor Akhir</th>
                                <th>Rekomendasi</th>
                                <th class="text-center" width="20%">{{ $isReadonly ? 'Detail' : 'Aksi' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($kompetitor->tesPsikologi) && count($kompetitor->tesPsikologi) > 0)
                                @foreach($kompetitor->tesPsikologi as $psi)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($psi->tanggal_tes)->translatedFormat('d F Y') }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $psi->pemeriksa ?? 'Tidak Disebutkan' }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($psi->persentase)
                                                <div class="fw-bold">{{ $psi->total_skor }} <span class="text-muted fw-normal">({{ $psi->persentase }}%)</span></div>
                                            @else
                                                <span class="text-muted fst-italic">Belum dinilai</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($psi->rekomendasi == 'Optimal' || $psi->rekomendasi == 'Sehat')
                                                <span class="text-success fw-bold"><i class="fas fa-check-circle me-1"></i>{{ $psi->rekomendasi }}</span>
                                            @elseif($psi->rekomendasi == 'Butuh Pengembangan')
                                                <span class="text-warning text-dark fw-bold"><i class="fas fa-exclamation-triangle me-1"></i>{{ $psi->rekomendasi }}</span>
                                            @elseif($psi->rekomendasi == 'Tidak Optimal')
                                                <span class="text-danger fw-bold"><i class="fas fa-times-circle me-1"></i>{{ $psi->rekomendasi }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <a href="{{ route('admin.kompetitor.psikologi.show', [$kompetitor->id, $psi->id]) }}" 
                                                   class="btn btn-xs {{ $isReadonly ? 'btn-primary text-white' : 'btn-info text-white' }} shadow-sm">
                                                    @if($isReadonly)
                                                        <i class="fas fa-eye me-1"></i> Lihat Data
                                                    @else
                                                        <i class="fas fa-clipboard-list me-1"></i> Kelola Nilai
                                                    @endif
                                                </a>
    
                                                @if(!$isReadonly)
                                                <form action="{{ route('admin.kompetitor.psikologi.destroy', [$kompetitor->id, $psi->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus riwayat tes psikologi ini beserta seluruh detail nilainya?');">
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
                                    <td colspan="5" class="text-center py-5 text-muted fst-italic">
                                        <div class="mb-3 opacity-25">
                                            <i class="fas fa-brain fa-3x"></i>
                                        </div>
                                        Belum ada data rekam psikologi untuk kompetitor ini.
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