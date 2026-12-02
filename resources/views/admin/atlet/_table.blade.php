{{-- resources/views/admin/atlet/_table.blade.php --}}

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-header bg-white py-3">
        <form action="{{ route('admin.atlet.index') }}" method="GET" class="m-0">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                
                <div class="d-flex align-items-center gap-3 flex-grow-1" style="max-width: 450px;">
                    <h4 class="card-title fw-bold text-dark mb-0 text-nowrap">Daftar Atlet</h4>
                    
                    <div class="input-group input-group-sm shadow-sm">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fa fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" 
                               placeholder="Cari Atlet..." 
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

                    <select name="kategori_id" class="form-select form-select-sm bg-light border-0 fw-bold text-secondary shadow-sm" style="width: 140px;" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    <a href="{{ route('admin.atlet.create') }}" class="btn btn-primary btn-sm shadow-sm text-nowrap ms-1" style="border-radius: 4px;">
                        <i class="fa fa-plus me-1"></i> Tambah Data
                    </a>

                </div>

            </div>
        </form>
    </div>
    
    <div class="card-body px-0 pb-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="bg-light text-center text-uppercase font-weight-bold text-muted small">
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 25%" class="text-start ps-4">Profil Atlet</th>
                        <th style="width: 20%" class="text-start">Cabor & Nomor</th>
                        <th style="width: 15%" class="text-start">Domisili & Fisik</th>
                        <th style="width: 12%" class="text-center">Status</th>

                        @if(auth()->user()->hasRole(['admin', 'super-admin']))
                            <th style="width: 8%" class="text-center">Verifikasi</th>
                        @endif

                        <th style="width: 5%">Akun</th>
                        <th style="width: 10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($atlets as $atlet)
                        @php
                            $hasAccount = $atlet->kode_atlet && \App\Models\User::where('user_id', $atlet->kode_atlet)->exists();
                        @endphp

                        <tr>
                            <td class="text-center text-muted fw-bold">{{ ($atlets->currentPage()-1)*$atlets->perPage()+$loop->iteration }}</td>
                            
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="me-3 position-relative" style="width: 60px; height: 60px; flex-shrink: 0;">
                                        @if($atlet->foto)
                                            <img src="{{ asset('storage/'.$atlet->foto) }}" alt="..." class="rounded-circle border shadow-sm" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center shadow-sm border" style="width: 100%; height: 100%; font-size: 16px; font-weight: bold;">
                                                {{ substr($atlet->nama_lengkap, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark text-truncate" style="max-width: 180px;">
                                            {{ $atlet->nama_lengkap }}
                                        </h6>
                                        <div class="small text-muted mt-1">
                                            <i class="fas fa-{{ $atlet->gender == 'putra' ? 'mars text-primary' : 'venus text-danger' }} me-1"></i> 
                                            {{ ucfirst($atlet->gender) }} | {{ \Carbon\Carbon::parse($atlet->tanggal_lahir)->age }} Thn
                                        </div>
                                        <div class="small text-dark fw-bold mt-1 text-truncate" style="font-size: 10px; max-width: 150px;">
                                            <i class="fas fa-id-card me-1 text-secondary"></i> {{ $atlet->kode_atlet ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-start">
                                <div class="d-flex flex-wrap gap-1 mb-1">
                                    @if($atlet->cabors && $atlet->cabors->count() > 0)
                                        @foreach($atlet->cabors as $cabor)
                                            <span class="badge bg-primary">{{ $cabor->nama_cabor }}</span>
                                        @endforeach
                                    @else
                                        <span class="badge bg-light text-muted border">-</span>
                                    @endif
                                </div>
                                
                                <div class="d-flex flex-column small text-muted mt-1">
                                    <span class="text-truncate" style="max-width: 150px;">
                                        <i class="fas fa-layer-group me-1 text-secondary" style="width: 12px;"></i> 
                                        {{ $atlet->kategori->nama_kategori ?? 'Kategori Umum' }}
                                    </span>
                                    
                                    <span class="text-truncate" style="max-width: 150px;" title="{{ $atlet->nomors ? implode(', ', $atlet->nomors->pluck('no_cabor')->toArray()) : 'Tanpa Nomor' }}">
                                        <i class="fas fa-running me-1 text-secondary" style="width: 12px;"></i> 
                                        @if($atlet->nomors && $atlet->nomors->count() > 0)
                                            {{ \Illuminate\Support\Str::limit(implode(', ', $atlet->nomors->pluck('no_cabor')->toArray()), 30) }}
                                        @else
                                            <span class="fst-italic text-muted">Tanpa Nomor</span>
                                        @endif
                                    </span>
                                </div>
                            </td>

                            <td class="text-start">
                                @if($atlet->kabupaten)
                                    <div class="fw-bold text-dark" style="font-size: 11px;">
                                        {{ \Illuminate\Support\Str::title(str_replace(['KABUPATEN', 'KOTA'], '', $atlet->kabupaten->nama)) }}
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                                
                                <div class="mt-1 d-flex gap-2 text-muted small">
                                    <span><i class="fas fa-ruler-vertical me-1"></i> {{ $atlet->tinggi_badan ? $atlet->tinggi_badan.'cm' : '-' }}</span>
                                    <span><i class="fas fa-weight me-1"></i> {{ $atlet->berat_badan ? $atlet->berat_badan.'kg' : '-' }}</span>
                                </div>
                            </td>

                            <td class="text-center align-middle">
                                @php
                                    $status = $atlet->status_verifikasi; 
                                    $catatan = $atlet->catatan_verifikasi;
                                    $verifierName = $atlet->verification && $atlet->verification->verifier ? $atlet->verification->verifier->name : 'Admin';
                                    $verifiedAt = $atlet->verification ? $atlet->verification->verified_at : null;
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
                                        <form action="{{ route('admin.verifikasi.update', ['type' => 'atlet', 'id' => $atlet->id]) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="verify">
                                            <button type="submit" class="btn btn-success btn-sm p-1 px-2" title="Setujui Data">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if($status != 'rejected')
                                        <button type="button" class="btn btn-danger btn-sm p-1 px-2" title="Tolak Data"
                                            onclick="promptTolak('{{ route('admin.verifikasi.update', ['type' => 'atlet', 'id' => $atlet->id]) }}')">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    @endif

                                </div>
                            </td>
                            @endif

                            <td class="text-center align-middle">
                                @if($atlet->kode_atlet)
                                    @if(auth()->user()->hasRole(['admin', 'super-admin']))
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input class="form-check-input account-toggle-atlet" type="checkbox" role="switch" 
                                                id="accountSwitchAtlet{{ $atlet->id }}" 
                                                data-id="{{ $atlet->id }}"
                                                {{ $hasAccount ? 'checked' : '' }}
                                                style="cursor: pointer;">
                                        </div>
                                        <label class="form-check-label small text-muted" for="accountSwitchAtlet{{ $atlet->id }}" id="labelSwitchAtlet{{ $atlet->id }}">
                                            {{ $hasAccount ? 'Aktif' : 'Nonaktif' }}
                                        </label>
                                    @else
                                        @if($hasAccount)
                                            <i class="fas fa-check-circle text-success" title="Aktif"></i>
                                        @else
                                            <i class="fas fa-times-circle text-muted" title="Nonaktif"></i>
                                        @endif
                                    @endif
                                @else
                                    <span class="badge bg-light text-danger border" style="font-size: 8px;">No ID</span>
                                @endif
                            </td>

                            <td class="text-center align-middle">
                                <div class="d-flex flex-column gap-2">
                                    <a href="{{ route('admin.atlet.show', $atlet->id) }}" 
                                       class="btn btn-sm btn-info text-white" 
                                       data-bs-toggle="tooltip" title="Lihat Detail">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    @if(auth()->user()->hasRole(['admin', 'super-admin', 'pemprov']) || auth()->user()->id == $atlet->user_id)
                                        <a href="{{ route('admin.atlet.edit', $atlet->id) }}" 
                                           class="btn btn-sm btn-warning text-white" 
                                           data-bs-toggle="tooltip" title="Edit Data">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    @endif

                                    @if(auth()->user()->hasRole(['admin', 'super-admin', 'pemprov']))
                                        <form action="{{ route('admin.atlet.destroy', $atlet->id) }}" 
                                              method="POST" 
                                              class="d-inline delete-form">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger w-100" 
                                                    data-bs-toggle="tooltip" title="Hapus Data">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole(['admin', 'super-admin']) ? '9' : '8' }}" class="text-center p-5 text-muted">
                                <div class="mb-3"><i class="fas fa-user-slash fa-3x opacity-25"></i></div>
                                <h6 class="fw-bold">Belum ada data atlet</h6>
                                <p class="small">Silakan klik tombol "Tambah Data" untuk memulai.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 px-4 pb-3 d-flex justify-content-end">
            {{ $atlets->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

    $(document).ready(function() {
        $('.account-toggle-atlet').change(function() {
            var atletId = $(this).data('id');
            var isActive = $(this).is(':checked');
            var label = $('#labelSwitchAtlet' + atletId);
            var checkbox = $(this);

            checkbox.prop('disabled', true);
            label.text('Processing...');

            $.ajax({
                url: "{{ route('admin.account.toggle', ['type' => 'atlet']) }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: atletId,
                    active: isActive ? 1 : 0
                },
                success: function(response) {
                    label.text(isActive ? 'Aktif' : 'Nonaktif');
                    checkbox.prop('disabled', false);
                },
                error: function(xhr) {
                    checkbox.prop('checked', !isActive);
                    label.text(!isActive ? 'Aktif' : 'Nonaktif');
                    checkbox.prop('disabled', false);
                    
                    let errMsg = "Gagal mengubah status akun.";
                    if(xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg += "\n" + xhr.responseJSON.message;
                    }
                    alert(errMsg);
                }
            });
        });
    });
</script>