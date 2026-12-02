{{-- resources/views/admin/tenaga_pendukung/_table.blade.php --}}

<style>
    .tree-view {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
        font-size: 11px;
    }
    .tree-view li {
        position: relative;
        padding-top: 3px;
        padding-bottom: 3px;
    }
    .tree-level-2 {
        list-style: none;
        padding-left: 20px;
        margin-top: 2px;
        margin-bottom: 2px;
        border-left: 1px dashed #adb5bd;
    }
    .tree-level-2 li {
        position: relative;
    }
    .tree-level-2 li::before {
        content: '';
        position: absolute;
        top: 12px;
        left: -20px;
        width: 15px;
        border-top: 1px dashed #adb5bd;
    }
    .tree-level-3 {
        list-style: none;
        padding-left: 20px;
        margin-top: 2px;
        margin-bottom: 2px;
        border-left: 1px dashed #ced4da;
    }
    .tree-level-3 li {
        position: relative;
        color: #6c757d;
    }
    .tree-level-3 li::before {
        content: '';
        position: absolute;
        top: 11px;
        left: -20px;
        width: 15px;
        border-top: 1px dashed #ced4da;
    }
    
    .btn-action-square {
        width: 30px;
        height: 30px;
        padding: 0 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
    }
</style>

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-header bg-white py-3">
        <form action="{{ route('admin.tenaga-pendukung.index') }}" method="GET" class="m-0">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                
                <div class="d-flex align-items-center gap-3 flex-grow-1" style="max-width: 450px;">
                    <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">Daftar Tenaga Pendukung</h4>
                    
                    <div class="input-group input-group-sm shadow-sm">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fa fa-search text-muted"></i>
                        </span>
                        <input type="text" name="q" class="form-control border-start-0 ps-0 bg-light" 
                               placeholder="Cari Nama / NIK..." 
                               value="{{ request('q') }}">
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    
                    @if(isset($cabors))
                    <select name="cabor_id" class="form-select form-select-sm bg-light border-0 fw-bold text-secondary shadow-sm" style="width: 150px;" onchange="this.form.submit()">
                        <option value="">Semua Cabor</option>
                        @foreach($cabors as $cb)
                            <option value="{{ $cb->id }}" {{ request('cabor_id') == $cb->id ? 'selected' : '' }}>
                                {{ $cb->nama_cabor }}
                            </option>
                        @endforeach
                    </select>
                    @endif

                    <select name="peran" class="form-select form-select-sm bg-light border-0 fw-bold text-secondary shadow-sm" style="width: 160px;" onchange="this.form.submit()">
                        <option value="">Semua Peran</option>
                        @if(isset($masterPerans))
                            @foreach($masterPerans as $peran)
                                <option value="{{ $peran->nama_peran }}" {{ request('peran') == $peran->nama_peran ? 'selected' : '' }}>
                                    {{ $peran->nama_peran }}
                                </option>
                            @endforeach
                        @endif
                    </select>

                    <select name="status" class="form-select form-select-sm bg-light border-0 fw-bold text-secondary shadow-sm" style="width: 130px;" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>

                    <a href="{{ route('admin.tenaga-pendukung.create') }}" class="btn btn-primary btn-sm shadow-sm text-nowrap ms-1" style="border-radius: 4px;">
                        <i class="fa fa-plus me-1"></i> Tambah Data
                    </a>

                </div>

            </div>
        </form>
    </div>
    
    <div class="card-body px-0 pb-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="bg-light text-center text-uppercase font-weight-bold text-muted small">
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 25%" class="text-start ps-4">Profil Pendukung</th>
                        <th style="width: 35%" class="text-start">Peran & Cabor Binaan</th>
                        <th style="width: 15%" class="text-start">Domisili</th>
                        <th style="width: 10%" class="text-center">Status</th>

                        @if(auth()->user()->hasRole(['admin', 'super-admin']))
                            <th style="width: 5%" class="text-center">Verifikasi</th>
                        @endif

                        <th style="width: 5%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td class="text-center text-muted fw-bold align-top py-3">{{ ($items->currentPage()-1)*$items->perPage()+$loop->iteration }}</td>
                            
                            <td class="ps-4 py-3 align-top">
                                {{-- [PERBAIKAN] Mengubah align-items-center menjadi align-items-start agar tetap di atas --}}
                                <div class="d-flex align-items-start">
                                    <div class="me-3 position-relative" style="width: 80px; height: 80px; flex-shrink: 0;">
                                        @if($item->foto)
                                            <img src="{{ asset('storage/'.$item->foto) }}" alt="..." class="rounded-circle border shadow-sm" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center shadow-sm border" style="width: 100%; height: 100%; font-size: 16px; font-weight: bold;">
                                                {{ substr($item->nama_lengkap, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark text-truncate" style="max-width: 180px;">
                                            {{ $item->nama_lengkap }}
                                        </h6>
                                        <div class="small text-muted mt-1" style="font-size: 11px;">
                                            <i class="fas fa-{{ $item->gender == 'putra' ? 'mars text-primary' : 'venus text-danger' }} me-1"></i> 
                                            {{ ucfirst($item->gender) }} | {{ \Carbon\Carbon::parse($item->tanggal_lahir)->age }} Thn
                                        </div>
                                        <div class="small text-dark fw-bold mt-1 text-truncate" style="font-size: 11px; max-width: 150px;">
                                            <i class="fas fa-id-card me-1 text-secondary"></i> {{ $item->kode_pendukung ?? '-' }}
                                        </div>
                                        <div class="mt-2">
                                            @if($item->user)
                                                <span class="badge bg-success-gradient" style="font-size: 9.5px;"><i class="fas fa-check-circle me-1"></i>Akun Aktif</span>
                                            @else
                                                <span class="badge bg-danger-gradient" style="font-size: 9.5px;"><i class="fas fa-times-circle me-1"></i>Tanpa Akun</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-start py-3 align-top">
                                <div class="fw-bold text-primary mb-2" style="font-size: 13px;">
                                    <i class="fas fa-user-tag me-1"></i> {{ $item->peran }}
                                </div>
                                
                                @if($item->cabors && $item->cabors->count() > 0)
                                    <ul class="tree-view">
                                        @foreach($item->cabors as $cabor)
                                            <li>
                                                <div class="fw-bold text-dark">
                                                    <i class="fas fa-shield-alt text-secondary me-1"></i> 
                                                    [{{ $cabor->pengurusPb->nama_singkat ?? '-' }}] {{ $cabor->nama_cabor }}
                                                </div>

                                                @php
                                                    $relatedNomors = $item->nomors ? $item->nomors->where('cabor_id', $cabor->id) : collect();
                                                @endphp

                                                @if($relatedNomors->count() > 0)
                                                    <ul class="tree-level-2">
                                                        @foreach($relatedNomors as $nomor)
                                                            <li>
                                                                <span class="badge bg-light text-secondary border border-secondary" style="font-size: 9.5px;">
                                                                    {{ $nomor->no_cabor }}
                                                                </span>

                                                                @php
                                                                    $relatedSpesialis = $item->spesialisasis ? $item->spesialisasis->where('cabor_nomor_id', $nomor->id) : collect();
                                                                @endphp

                                                                @if($relatedSpesialis->count() > 0)
                                                                    <ul class="tree-level-3 mt-1">
                                                                        @foreach($relatedSpesialis as $spesialis)
                                                                            <li>
                                                                                <i class="fas fa-bullseye me-1" style="font-size: 8px;"></i>
                                                                                {{ $spesialis->spesialis }}
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <div class="mt-2">
                                        <span class="badge bg-success-gradient"><i class="fas fa-globe me-1"></i> Terdata di Semua PB & Cabor (Umum)</span>
                                    </div>
                                @endif
                            </td>

                            <td class="text-start align-top py-3">
                                @if($item->kabupaten)
                                    <div class="fw-bold text-dark" style="font-size: 11px;">
                                        {{ \Illuminate\Support\Str::title($item->kabupaten->nama) }}
                                    </div>
                                    <div class="text-muted fst-italic mt-1" style="font-size: 10px;">
                                        {{ \Illuminate\Support\Str::title($item->provinsi->nama ?? '') }}
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>

                            <td class="text-center align-top py-3">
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
                                        Oleh: <br><strong>{{ $verifierName }}</strong><br>
                                        {{ $verifiedAt ? \Carbon\Carbon::parse($verifiedAt)->format('d/m/y H:i') : '' }}
                                    </div>

                                @elseif($status == 'rejected')
                                    <span class="badge bg-danger rounded-pill mb-1" style="font-size: 10px;">
                                        <i class="fa fa-times-circle me-1"></i> Ditolak
                                    </span>
                                    <div class="text-muted fst-italic mb-1" style="font-size: 0.65rem;">
                                        Oleh: <br><strong>{{ $verifierName }}</strong>
                                    </div>
                                    @if($catatan)
                                        <div class="badge bg-light text-danger border border-danger text-wrap text-start mt-1" style="font-size: 0.65rem; max-width: 120px; margin: 0 auto;">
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
                            <td class="text-center align-top py-3">
                                <div class="d-flex justify-content-center gap-1 flex-wrap">
                                    
                                    @if($status != 'verified')
                                        <form action="{{ route('admin.verifikasi.update', ['type' => 'tenaga_pendukung', 'id' => $item->id]) }}" method="POST" class="m-0 p-0">
                                            @csrf
                                            <input type="hidden" name="action" value="verify">
                                            <button type="submit" class="btn btn-success btn-action-square shadow-sm" data-bs-toggle="tooltip" title="Setujui Data">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if($status != 'rejected')
                                        <button type="button" class="btn btn-danger btn-action-square shadow-sm" data-bs-toggle="tooltip" title="Tolak Data"
                                            onclick="promptTolak('{{ route('admin.verifikasi.update', ['type' => 'tenaga_pendukung', 'id' => $item->id]) }}')">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    @endif

                                </div>
                            </td>
                            @endif

                            <td class="text-center align-top py-3">
                                <div class="d-flex justify-content-center gap-1 flex-wrap">
                                    <a href="{{ route('admin.tenaga-pendukung.show', $item->id) }}" class="btn btn-info text-white btn-action-square shadow-sm" data-bs-toggle="tooltip" title="Lihat Detail">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    @if(auth()->user()->hasRole(['admin', 'super-admin', 'pemprov', 'cabor']) || auth()->user()->id == $item->user_id)
                                        <a href="{{ route('admin.tenaga-pendukung.edit', $item->id) }}" class="btn btn-warning text-white btn-action-square shadow-sm" data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif

                                    @if(auth()->user()->hasRole(['admin', 'super-admin', 'pemprov']))
                                        <form action="{{ route('admin.tenaga-pendukung.destroy', $item->id) }}" method="POST" class="m-0 p-0 delete-form" onsubmit="return confirm('Yakin hapus data tenaga pendukung ini? Akun login juga akan dihapus.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-action-square shadow-sm" data-bs-toggle="tooltip" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole(['admin', 'super-admin']) ? '7' : '6' }}" class="text-center p-5 text-muted">
                                <div class="mb-3"><i class="fas fa-user-slash fa-3x opacity-25"></i></div>
                                <h6 class="fw-bold">Belum ada data tenaga pendukung</h6>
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