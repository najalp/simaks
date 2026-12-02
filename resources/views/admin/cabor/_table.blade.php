{{-- resources/views/admin/cabor/_table.blade.php --}}

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h4 class="card-title fw-bold text-dark mb-0">Daftar Cabang Olahraga</h4>
            
            <div class="d-flex align-items-center gap-2">
                <form action="{{ route('admin.cabor.index') }}" method="GET" class="d-flex">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fa fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" 
                               placeholder="Cari Cabor..." 
                               value="{{ request('search') }}">
                    </div>
                </form>

                <a href="{{ route('admin.cabor.create') }}" class="btn btn-primary btn-sm shadow-sm" style="border-radius: 4px;">
                    <i class="fa fa-plus me-1"></i> Tambah Data
                </a>
            </div>
        </div>
    </div>
    
    <div class="card-body px-0 pb-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="bg-light text-center text-uppercase font-weight-bold text-muted small">
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 8%">Logo</th>
                        <th style="width: 20%" class="text-start ps-4">Identitas Cabor & Akun</th>
                        <th style="width: 15%" class="text-start">Organisasi Induk</th>
                        <th style="width: 25%" class="text-start">Nomor & Spesialisasi</th>
                        <th style="width: 12%" class="text-center">Status</th>

                        @if(auth()->user()->hasRole(['admin', 'super-admin']))
                            <th style="width: 10%" class="text-center">Verifikasi</th>
                        @endif

                        <th style="width: 10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ ($items->currentPage()-1)*$items->perPage()+$loop->iteration }}</td>
                            
                            <td class="text-center py-3">
                                <div class="avatar avatar-xl mx-auto">
                                    @if($item->gambar)
                                        <img src="{{ asset('storage/'.$item->gambar) }}" 
                                             alt="Logo" 
                                             class="avatar-img rounded-circle border-2 border-white shadow-sm bg-white"
                                             style="object-fit: contain; padding: 2px;">
                                    @else
                                        <span class="avatar-title rounded-circle border-2 border-white bg-primary shadow-sm text-white fw-bold fs-5">
                                            {{ substr($item->nama_cabor, 0, 2) }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td class="ps-4 align-top py-3">
                                <h6 class="fw-bold text-primary mb-2">{{ $item->nama_cabor }}</h6>
                                
                                <div class="mb-1">
                                    @php $kodeLogin = "63009" . str_pad($item->id, 3, "0", STR_PAD_LEFT); @endphp
                                    <span class="badge bg-light text-dark border shadow-sm" style="font-size: 10px;">
                                        <i class="fas fa-id-card me-1 text-secondary"></i> ID: {{ $kodeLogin }}
                                    </span>
                                </div>

                                <div class="d-flex align-items-center text-muted small">
                                    <i class="fas fa-envelope text-warning me-2"></i>
                                    <span class="text-truncate" style="max-width: 200px;">{{ $item->email }}</span>
                                </div>
                            </td>

                            <td class="text-start align-top py-3">
                                @if($item->pengurusPb)
                                    <div class="fw-bold text-dark small">{{ $item->pengurusPb->nama_singkat }}</div>
                                    <div class="text-muted small text-truncate" style="max-width: 120px; font-size: 10px;">
                                        {{ $item->pengurusPb->nama_lengkap }}
                                    </div>
                                @else
                                    <span class="text-muted fst-italic small">-</span>
                                @endif
                            </td>

                            <td class="align-top py-3">
                                @if($item->nomors->count() > 0)
                                    <div class="d-flex flex-column gap-2">
                                        @foreach($item->nomors as $nomor)
                                            <div class="d-flex flex-column">
                                                <div class="fw-bold text-dark small mb-1" style="font-size: 11px;">
                                                    <span class="text-primary me-1">{{ $loop->iteration }}.</span> {{ $nomor->no_cabor }}
                                                </div>

                                                @if($nomor->spesialis->count() > 0)
                                                    <div class="d-flex flex-column ps-3" style="border-left: 2px solid #e9ecef;">
                                                        @foreach($nomor->spesialis as $spesialis)
                                                            <div class="text-muted small" style="font-size: 10px; line-height: 1.4;">
                                                                <span class="fw-bold me-1 text-secondary">-</span> {{ $spesialis->spesialis }}
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-muted fst-italic ps-3 small" style="font-size: 9px;">- Belum ada spesialis -</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="badge bg-light text-muted border">Belum ada Nomor Tanding</span>
                                @endif
                            </td>

                            <td class="text-center align-middle">
                                @php
                                    $status = $item->status_verifikasi; 
                                    $catatan = $item->catatan_verifikasi;
                                    $verifierName = $item->verification && $item->verification->verifier ? $item->verification->verifier->name : 'Admin';
                                    $verifiedAt = $item->verification ? $item->verification->verified_at : null;
                                @endphp

                                @if($status == 'verified')
                                    <span class="badge bg-success rounded-pill mb-1" style="font-size: 10px;">
                                        <i class="fa fa-check-circle me-1"></i> Valid
                                    </span>
                                    <div class="text-muted fst-italic" style="font-size: 0.65rem; line-height: 1.2;">
                                        Oleh: <strong>{{ $verifierName }}</strong><br>
                                        {{ $verifiedAt ? \Carbon\Carbon::parse($verifiedAt)->format('d/m/y H:i') : '' }}
                                    </div>

                                @elseif($status == 'rejected')
                                    <span class="badge bg-danger rounded-pill mb-1" style="font-size: 10px;">
                                        <i class="fa fa-times-circle me-1"></i> Ditolak
                                    </span>
                                    <div class="text-muted fst-italic mb-1" style="font-size: 0.65rem;">
                                        Oleh: <strong>{{ $verifierName }}</strong>
                                    </div>
                                    @if($catatan)
                                        <div class="badge bg-light text-danger border border-danger text-wrap text-start" style="font-size: 0.65rem; max-width: 100%;">
                                            Note: {{ $catatan }}
                                        </div>
                                    @endif

                                @else
                                    <span class="badge bg-warning text-dark rounded-pill" style="font-size: 10px;">
                                        <i class="fa fa-clock me-1"></i> Pending
                                    </span>
                                @endif
                            </td>

                            @if(auth()->user()->hasRole(['admin', 'super-admin']))
                            <td class="text-center align-middle">
                                <div class="d-flex justify-content-center gap-1">
                                    
                                    @if($status != 'verified')
                                        <form action="{{ route('admin.verifikasi.update', ['type' => 'cabor', 'id' => $item->id]) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="verify">
                                            <button type="submit" class="btn btn-success btn-sm p-1 px-2" title="Setujui Data">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if($status != 'rejected')
                                        <button type="button" class="btn btn-danger btn-sm p-1 px-2" title="Tolak Data"
                                            onclick="promptTolak('{{ route('admin.verifikasi.update', ['type' => 'cabor', 'id' => $item->id]) }}')">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    @endif

                                </div>
                            </td>
                            @endif

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.cabor.show', $item->id) }}" class="btn btn-info btn-sm text-white shadow-sm py-1 px-2" data-bs-toggle="tooltip" title="Lihat Detail">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    
                                    @if(auth()->user()->hasRole(['admin', 'super-admin']) || (auth()->user()->hasRole('pemprov') && auth()->user()->kode_pemprov && intval(substr(auth()->user()->kode_pemprov, -3)) == $item->pengurus_pbs_id))
                                        <a href="{{ route('admin.cabor.edit', $item->id) }}" class="btn btn-warning btn-sm text-white shadow-sm py-1 px-2" data-bs-toggle="tooltip" title="Edit Data">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    @endif

                                    @if(auth()->user()->hasRole(['admin', 'super-admin']))
                                        <form action="{{ route('admin.cabor.destroy', $item->id) }}" method="POST" class="d-inline delete-form" onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm shadow-sm py-1 px-2" data-bs-toggle="tooltip" title="Hapus Data">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole(['admin', 'super-admin']) ? '8' : '7' }}" class="text-center text-muted p-5">
                                <div class="mb-3"><i class="fas fa-running fa-3x text-secondary opacity-25"></i></div>
                                <h6 class="fw-bold">Belum ada data Cabang Olahraga</h6>
                                <p class="small">Silakan klik tombol "Tambah Data" untuk memulai.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 px-4 pb-3 d-flex justify-content-end">
            {{ $items->links('pagination::bootstrap-5') }}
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