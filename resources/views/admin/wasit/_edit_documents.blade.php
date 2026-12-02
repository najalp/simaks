{{-- resources/views/admin/wasit/_edit_documents.blade.php --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius: 8px;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold text-dark mb-0"><i class="fas fa-file-contract me-2 text-primary"></i>Dokumen Pendukung Wasit</h5>
        <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="fas fa-plus me-1"></i> Tambah Dokumen
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Nama Dokumen</th>
                        <th>Jenis & Level</th>
                        <th>Nomor & Tanggal</th>
                        <th>Masa Berlaku</th>
                        <th class="text-center">File</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wasit->dokumen as $dok)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $dok->nama_dokumen }}</div>
                                <div class="small text-muted"><i class="fas fa-building me-1"></i>{{ $dok->penyelenggara }}</div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $dok->tipe_dokumen == 'sertifikat' ? 'success' : ($dok->tipe_dokumen == 'lisensi' ? 'warning' : 'info') }} mb-1">
                                    {{ ucfirst($dok->tipe_dokumen) }}
                                </span>
                                @if($dok->level)
                                    <div class="small text-muted">Lvl: {{ $dok->level }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="small text-dark fw-bold">{{ $dok->nomor_dokumen ?? '-' }}</div>
                                <div class="small text-muted">{{ $dok->tanggal_terbit ? $dok->tanggal_terbit->format('d M Y') : '-' }}</div>
                            </td>
                            <td>
                                @if($dok->tanggal_berakhir)
                                    @if($dok->tanggal_berakhir < now())
                                        <span class="badge bg-danger">Expired</span>
                                        <div class="small text-danger fw-bold mt-1">{{ $dok->tanggal_berakhir->format('d M Y') }}</div>
                                    @else
                                        <span class="badge bg-success">Aktif</span>
                                        <div class="small text-muted mt-1">{{ $dok->tanggal_berakhir->format('d M Y') }}</div>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">Seumur Hidup</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ $dok->file_url }}" target="_blank" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Lihat File">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-warning" onclick='editDokumen(@json($dok))' title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.wasit.dokumen.destroy', ['wasit' => $wasit->id, 'dokumen' => $dok->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus dokumen ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="mb-3">
                                    <div class="avatar avatar-xl">
                                        <span class="avatar-title rounded-circle border border-white bg-light text-muted">
                                            <i class="fas fa-folder-open fa-2x"></i>
                                        </span>
                                    </div>
                                </div>
                                <h6 class="fw-bold">Belum ada dokumen</h6>
                                <p class="small mb-0">Silakan tambahkan sertifikat, lisensi, atau dokumen lainnya.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('admin.wasit._modal_dokumen')