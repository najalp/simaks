{{-- resources/views/admin/laporan/atlet/_dokumen.blade.php --}}

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">
            <i class="fas fa-file-alt me-2 text-primary"></i>Laporan Dokumen Administratif Atlet
        </h4>
    </div>
    
    <div class="card-body px-3 pb-3">
        <div class="table-responsive" style="border: 1px solid #ebedf2; border-radius: 5px;">
            <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                <thead class="bg-light text-center fw-bold text-dark align-middle">
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th class="text-start" style="width: 25%;">Profil Atlet</th>
                        <th class="text-start" style="width: 25%;">Cabang Olahraga</th>
                        <th class="text-start">Jenis Dokumen</th>
                        <th class="text-center">Tanggal Upload</th>
                        <th class="text-center">Aksi / File</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $globalNo = ($atlets->currentPage() - 1) * $atlets->perPage() + 1; 
                    @endphp

                    @forelse ($atlets as $atlet)
                        @php
                            $dokumens = \Illuminate\Support\Facades\DB::table('atlet_documents')
                                        ->where('atlet_id', $atlet->id)
                                        ->orderBy('created_at', 'desc')
                                        ->get();
                                        
                            $rowspan = $dokumens->count() > 0 ? $dokumens->count() : 1;
                        @endphp

                        @if($dokumens->count() == 0)
                            <tr>
                                <td class="text-center fw-bold text-muted bg-white">{{ $globalNo++ }}</td>
                                <td class="bg-white">
                                    <div class="fw-bold text-dark">{{ $atlet->nama_lengkap }}</div>
                                    <div class="small text-muted"><i class="fas fa-id-card me-1"></i>{{ $atlet->kode_atlet ?? '-' }}</div>
                                </td>
                                <td class="bg-white">
                                    @if($atlet->cabors && $atlet->cabors->count() > 0)
                                        @foreach($atlet->cabors as $cabor)
                                            <span class="badge bg-primary mb-1">{{ $cabor->nama_cabor }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td colspan="3" class="text-center text-muted fst-italic bg-light py-3">
                                    Belum ada dokumen yang diunggah.
                                </td>
                            </tr>
                        @else
                            @foreach($dokumens as $dIndex => $doc)
                                @php
                                    $ext = strtolower(pathinfo($doc->file_path, PATHINFO_EXTENSION));
                                    $icon = in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) ? 'fa-image text-warning' : 'fa-file-pdf text-danger';
                                @endphp
                                
                                <tr>
                                    @if($dIndex == 0)
                                        <td rowspan="{{ $rowspan }}" class="text-center fw-bold text-muted align-middle bg-white">
                                            {{ $globalNo++ }}
                                        </td>
                                        <td rowspan="{{ $rowspan }}" class="align-middle bg-white">
                                            <div class="fw-bold text-dark">{{ $atlet->nama_lengkap }}</div>
                                            <div class="small text-muted"><i class="fas fa-id-card me-1"></i>{{ $atlet->kode_atlet ?? '-' }}</div>
                                        </td>
                                        <td rowspan="{{ $rowspan }}" class="align-middle bg-white">
                                            @if($atlet->cabors && $atlet->cabors->count() > 0)
                                                @foreach($atlet->cabors as $cabor)
                                                    <span class="badge bg-primary mb-1">{{ $cabor->nama_cabor }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    @endif

                                    <td class="fw-bold text-secondary">
                                        <i class="fas {{ $icon }} me-2"></i> {{ $doc->jenis }}
                                    </td>
                                    <td class="text-center small text-muted">
                                        {{ date('d M Y, H:i', strtotime($doc->created_at)) }}
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" 
                                           class="btn btn-xs btn-outline-primary shadow-sm" style="border-radius: 4px;">
                                            <i class="fas fa-external-link-alt me-1"></i> Lihat File
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif

                    @empty
                        <tr>
                            <td colspan="6" class="text-center p-5 text-muted bg-white">
                                <div class="mb-3"><i class="fas fa-folder-open fa-3x opacity-25"></i></div>
                                <h6 class="fw-bold">Belum ada data atlet</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Menampilkan {{ $atlets->firstItem() ?? 0 }} - {{ $atlets->lastItem() ?? 0 }} dari {{ $atlets->total() }} atlet</div>
            <div>{{ $atlets->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>