{{-- resources/views/admin/wasit/_table.blade.php --}}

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
        <form action="{{ route('admin.wasit.index') }}" method="GET" class="m-0">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                
                <div class="d-flex align-items-center gap-3 flex-grow-1" style="max-width: 450px;">
                    <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">Daftar Wasit</h4>
                    
                    <div class="input-group input-group-sm shadow-sm">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fa fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" 
                               placeholder="Cari Nama / Kode / NIK..." 
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <select name="cabor_id" class="form-select form-select-sm bg-light border-0 fw-bold text-secondary shadow-sm" style="width: 150px;" onchange="this.form.submit()">
                        <option value="">Semua Cabor</option>
                        @foreach($cabors as $cb)
                            <option value="{{ $cb->id }}" {{ request('cabor_id') == $cb->id ? 'selected' : '' }}>
                                {{ $cb->nama_cabor }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="form-select form-select-sm bg-light border-0 fw-bold text-secondary shadow-sm" style="width: 130px;" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>

                    <a href="{{ route('admin.wasit.create') }}" class="btn btn-primary btn-sm shadow-sm text-nowrap ms-1" style="border-radius: 4px;">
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
                        <th style="width: 25%" class="text-start ps-4">Profil Wasit & Juri</th>
                        <th style="width: 30%" class="text-start">Cabor & Spesialisasi</th>
                        <th style="width: 15%" class="text-start">Lisensi Kepemimpinan</th>
                        <th style="width: 10%" class="text-center">Status</th>

                        @if(auth()->user()->hasRole(['admin', 'super-admin']))
                            <th style="width: 5%" class="text-center">Verifikasi</th>
                        @endif

                        <th style="width: 5%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($wasits as $wasit)
                        <tr>
                            <td class="text-center text-muted fw-bold align-top py-3">
                                {{ ($wasits->currentPage()-1)*$wasits->perPage()+$loop->iteration }}
                            </td>
                            
                            <td class="ps-4 py-3 align-top">
                                <div class="d-flex align-items-start">
                                    <div class="me-3 position-relative" style="width: 80px; height: 80px; flex-shrink: 0;">
                                        @if($wasit->foto)
                                            <img src="{{ asset('storage/'.$wasit->foto) }}" alt="..." class="rounded-circle border shadow-sm" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center shadow-sm border" style="width: 100%; height: 100%; font-size: 16px; font-weight: bold;">
                                                {{ substr($wasit->nama_lengkap, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark">
                                            {{ $wasit->nama_lengkap }}
                                        </h6>
                                        <div class="small text-muted mt-1" style="font-size: 11px;">
                                            <i class="fas fa-{{ $wasit->gender == 'putra' ? 'mars text-primary' : 'venus text-danger' }} me-1"></i> 
                                            {{ ucfirst($wasit->gender) }} | {{ $wasit->usia }}
                                        </div>
                                        <div class="small text-dark fw-bold mt-1" style="font-size: 10px;">
                                            <i class="fas fa-id-card me-1 text-secondary"></i> {{ $wasit->kode_wasit ?? '-' }}
                                        </div>
                                        <div class="mt-2">
                                            @if($wasit->user)
                                                <span class="badge bg-success text-white" style="font-size: 9px;"><i class="fas fa-check-circle me-1"></i>Akun Aktif</span>
                                            @else
                                                <span class="badge bg-danger text-white" style="font-size: 9px;"><i class="fas fa-times-circle me-1"></i>Tanpa Akun</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-start py-3 align-top">
                                @php
                                    $treeData = [];
                                    
                                    if ($wasit->cabors) {
                                        foreach($wasit->cabors as $cb) {
                                            $treeData[$cb->id] = [
                                                'cabor' => $cb,
                                                'nomors' => []
                                            ];
                                        }
                                    }

                                    if ($wasit->nomors) {
                                        foreach($wasit->nomors as $nm) {
                                            $cid = $nm->cabor_id;
                                            if (isset($treeData[$cid])) {
                                                $treeData[$cid]['nomors'][$nm->id] = [
                                                    'nomor' => $nm,
                                                    'spesialisasis' => []
                                                ];
                                            }
                                        }
                                    }

                                    if ($wasit->spesialisasis) {
                                        foreach($wasit->spesialisasis as $sp) {
                                            $nid = $sp->cabor_nomor_id ?? $sp->nomor_id; // Sesuaikan field jika beda
                                            if($nid) {
                                                $nmObj = \App\Models\CaborNomor::find($nid);
                                                if($nmObj && isset($treeData[$nmObj->cabor_id]['nomors'][$nid])) {
                                                    $treeData[$nmObj->cabor_id]['nomors'][$nid]['spesialisasis'][] = $sp;
                                                }
                                            }
                                        }
                                    }
                                @endphp

                                @if(!empty($treeData))
                                    <ul class="tree-view">
                                        @foreach($treeData as $caborId => $dataCabor)
                                            <li>
                                                <div class="fw-bold text-dark">
                                                    <i class="fas fa-medal text-success me-1"></i> 
                                                    [{{ $dataCabor['cabor']->pengurusPb->nama_singkat ?? '-' }}] {{ $dataCabor['cabor']->nama_cabor }}
                                                </div>

                                                @if(!empty($dataCabor['nomors']))
                                                    <ul class="tree-level-2">
                                                        @foreach($dataCabor['nomors'] as $nomorId => $dataNomor)
                                                            <li>
                                                                <span class="text-primary fw-bold" style="font-size: 10px;">{{ $dataNomor['nomor']->no_cabor }}</span>
                                                                
                                                                @if(!empty($dataNomor['spesialisasis']))
                                                                    <ul class="tree-level-3">
                                                                        @foreach($dataNomor['spesialisasis'] as $sp)
                                                                            <li><i class="fas fa-caret-right me-1"></i>{{ $sp->spesialis }}</li>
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
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>

                            <td class="text-start py-3 align-top">
                                @php
                                    $firstCabor = $wasit->cabors->first();
                                    $mID = $firstCabor && $firstCabor->pivot ? $firstCabor->pivot->master_lisensi_id : null;
                                    $lisensiSpesifik = $firstCabor && $firstCabor->pivot ? $firstCabor->pivot->nama_lisensi_spesifik : null;
                                    $master = $mID ? \App\Models\MasterLisensiWasit::find($mID) : null;
                                @endphp

                                @if($master || $lisensiSpesifik)
                                    @if($master)
                                        <div class="fw-bold text-dark" style="font-size: 11px;">
                                            <i class="fas fa-certificate text-warning me-1"></i>{{ $master->jenjang_level }}
                                        </div>
                                        <div class="small text-muted" style="font-size: 9px;">Tingkat {{ $master->tingkat_skala }}</div>
                                    @endif
                                    @if($lisensiSpesifik)
                                        <div class="text-primary fst-italic mt-1" style="font-size: 10px; line-height: 1.2;">
                                            {{ $lisensiSpesifik }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted small">Belum ada</span>
                                @endif
                            </td>

                            <td class="text-center align-top py-3">
                                @php
                                    $status = $wasit->status_verifikasi; 
                                    $catatan = $wasit->catatan_verifikasi;
                                    $verifiedAt = $wasit->verification ? $wasit->verification->verified_at : null;
                                @endphp

                                @if($status == 'verified')
                                    <span class="badge bg-success rounded-pill mb-1" style="font-size: 9px;">
                                        <i class="fa fa-check-circle me-1"></i> Valid
                                    </span>
                                    <div class="text-muted fst-italic" style="font-size: 0.65rem;">
                                        {{ $verifiedAt ? \Carbon\Carbon::parse($verifiedAt)->format('d/m/y') : '' }}
                                    </div>
                                @elseif($status == 'rejected')
                                    <span class="badge bg-danger rounded-pill mb-1" style="font-size: 9px;">
                                        <i class="fa fa-times-circle me-1"></i> Ditolak
                                    </span>
                                    @if($catatan)
                                        <div class="text-danger fst-italic" style="font-size: 0.6rem; max-width: 100px; margin: 0 auto; line-height: 1;">
                                            Note: {{ \Illuminate\Support\Str::limit($catatan, 30) }}
                                        </div>
                                    @endif
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill" style="font-size: 9px;">
                                        <i class="fa fa-clock me-1"></i> Pending
                                    </span>
                                @endif
                            </td>

                            @if(auth()->user()->hasRole(['admin', 'super-admin']))
                            <td class="text-center align-top py-3">
                                <div class="d-flex justify-content-center gap-1">
                                    @if($status != 'verified')
                                        <form action="{{ route('admin.verifikasi.update', ['type' => 'wasit', 'id' => $wasit->id]) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="verify">
                                            <button type="submit" class="btn btn-success btn-action-square shadow-sm" title="Setujui">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if($status != 'rejected')
                                        <button type="button" class="btn btn-danger btn-action-square shadow-sm" title="Tolak"
                                            onclick="promptTolak('{{ route('admin.verifikasi.update', ['type' => 'wasit', 'id' => $wasit->id]) }}')">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                            @endif

                            <td class="text-center align-top py-3">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.wasit.show', $wasit->id) }}" class="btn btn-info text-white btn-action-square shadow-sm" title="Detail">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.wasit.edit', $wasit->id) }}" class="btn btn-warning text-white btn-action-square shadow-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.wasit.destroy', $wasit->id) }}" method="POST" class="m-0 p-0" onsubmit="return confirm('Yakin hapus data wasit ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-action-square shadow-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole(['admin', 'super-admin']) ? '7' : '6' }}" class="text-center p-5 text-muted">
                                <div class="mb-3"><i class="fas fa-user-slash fa-3x opacity-25"></i></div>
                                <h6 class="fw-bold">Belum ada data wasit & juri</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 px-4 pb-3 d-flex justify-content-end">
            {{ $wasits->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script>
    function promptTolak(url) {
        let catatan = prompt("Masukkan alasan penolakan:", "Data tidak lengkap/sesuai");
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
        }
    }
</script>