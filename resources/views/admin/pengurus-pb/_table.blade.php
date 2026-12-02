{{-- resources/views/admin/pengurus-pb/_table.blade.php --}}
<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h4 class="card-title fw-bold text-dark mb-0">Daftar Pengurus Provinsi</h4>
            
            <div class="d-flex align-items-center gap-2">
                <form action="{{ route('admin.pengurus-pb.index') }}" method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <input type="text" 
                               name="search" 
                               class="form-control border-start-0 ps-0 bg-light" 
                               placeholder="Cari Organisasi..." 
                               value="{{ request('search') }}"
                               aria-label="Search">
                    <button class="btn btn-outline-secondary bg-light" type="submit">
                        <i class="fa fa-search"></i>
                    </button>
                </div>
            </form>

                <a href="{{ route('admin.pengurus-pb.create') }}" class="btn btn-primary btn-sm shadow-sm" style="border-radius: 4px;">
                    <i class="fa fa-plus me-1"></i> Tambah
                </a>
            </div>
        </div>
    </div>
    
    <div class="card-body px-0 pb-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="bg-light text-center small text-muted text-uppercase fw-bold">
                    <tr>
                        <th style="width: 4%">No</th>
                        <th style="width: 8%">Logo</th>
                        <th style="width: 15%">Nama Organisasi</th>
                        <th style="width: 10%">Data Cabor</th> 
                        <th style="width: 15%">Struktur Pimpinan</th>
                        <th style="width: 15%">Kontak & Domisili</th>
                        <th style="width: 10%">Legalitas</th>
                        
                        <th style="width: 10%">Status & Verifikator</th>
                        
                        @if(auth()->user()->hasRole(['admin', 'super-admin']))
                            <th style="width: 8%">Aksi Verifikasi</th>
                            <th style="width: 8%">Akun</th>
                        @endif

                        <th style="width: 5%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        @php
                            $kodeLogin = "63001" . str_pad($item->id, 3, "0", STR_PAD_LEFT);
                            $hasAccount = \App\Models\User::where('user_id', $kodeLogin)->exists();
                        @endphp

                        <tr>
                            <td class="text-center fw-bold">{{ ($items->currentPage()-1)*$items->perPage()+$loop->iteration }}</td>
                            
                            <td class="text-center bg-white">
                                @if($item->logo)
                                    <a href="{{ asset('storage/'.$item->logo) }}" target="_blank">
                                        <img src="{{ asset('storage/'.$item->logo) }}" 
                                             alt="logo" 
                                             width="60" 
                                             class="img-fluid" 
                                             style="max-height: 60px; object-fit: contain;">
                                    </a>
                                @else
                                    <div class="avatar-xl mx-auto">
                                        <span class="avatar-title bg-secondary rounded-circle text-white fw-bold fs-4">
                                            {{ substr($item->nama_singkat, 0, 2) }}
                                        </span>
                                    </div>
                                    <small class="text-muted d-block mt-1" style="font-size: 10px;">No Logo</small>
                                @endif
                            </td>

                            <td>
                                <h6 class="fw-bold text-primary mb-1" style="font-size: 13px;">{{ $item->nama_singkat }}</h6>
                                <div class="text-dark fw-bold lh-sm small">{{ $item->nama_lengkap }}</div>
                            </td>

                            <td class="align-top py-3">
                                @if($item->cabors->count() > 0)
                                    <div class="mb-1 text-muted small" style="font-size: 10px;">
                                        Total: <b class="text-dark">{{ $item->cabors->count() }}</b> Cabor
                                    </div>
                                    <div class="d-flex flex-column gap-1">
                                        @foreach($item->cabors->take(3) as $cabor)
                                            <span class="badge bg-light text-dark fw-normal border text-start ps-1" style="font-size: 10px;">
                                                <i class="fas fa-caret-right text-muted me-1"></i> {{ $cabor->nama_cabor }}
                                            </span>
                                        @endforeach
                                        @if($item->cabors->count() > 3)
                                            <span class="badge bg-light text-muted border text-start ps-1" style="font-size: 10px;">
                                                +{{ $item->cabors->count() - 3 }} Lainnya
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="badge bg-light text-muted border small">Belum ada Cabor</span>
                                @endif
                            </td>

                            <td class="align-top py-3">
                                <div class="mb-2">
                                    <span class="badge badge-black p-1">Ketua Umum</span><br>
                                    <span class="fw-bold text-dark">{{ $item->ketua_umum ?? '-' }}</span>
                                </div>
                                <div class="mb-1" style="font-size: 12px;">
                                    <span class="text-muted fw-bold">Sekretaris:</span> <br>
                                    {{ $item->sekretaris_umum ?? '-' }}
                                </div>
                                <div style="font-size: 12px;">
                                    <span class="text-muted fw-bold">Bendahara:</span> <br>
                                    {{ $item->bendahara_umum ?? '-' }}
                                </div>
                            </td>

                            <td class="align-top py-3">
                                <div class="mb-2 pb-2 border-bottom">
                                    <small class="text-muted fw-bold d-block" style="font-size: 9px;">ID LOGIN:</small>
                                    <span class="badge bg-primary text-white" style="font-size: 11px; letter-spacing: 0.5px;">
                                        <i class="fas fa-id-badge me-1"></i>
                                        {{ '63001' . str_pad($item->id, 3, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>

                                @if($item->email_resmi)
                                    <div class="mb-1 text-truncate" style="max-width: 140px;">
                                        <i class="fa fa-envelope text-warning me-1"></i> 
                                        <span class="text-muted small" title="{{ $item->email_resmi }}">{{ $item->email_resmi }}</span>
                                    </div>
                                @endif
                                
                                @if($item->nomor_kontak)
                                    <div class="mb-2">
                                        <i class="fa fa-phone text-success me-1"></i> 
                                        <span class="fw-bold text-dark small">{{ $item->nomor_kontak }}</span>
                                    </div>
                                @endif

                                <div class="p-1 bg-light rounded border small" style="font-size: 10px; line-height: 1.2;">
                                    <i class="fa fa-map-marker-alt text-danger me-1"></i> 
                                    @if($item->regency)
                                        <span class="fw-bold">{{ Str::title($item->regency->nama) }}</span>
                                    @else
                                        <span class="text-muted fst-italic">Kota -</span>
                                    @endif
                                </div>
                            </td>

                            <td class="align-top py-3">
                                <div class="mb-2">
                                    @if($item->masa_bakti_mulai && $item->masa_bakti_selesai)
                                        <span class="badge {{ $item->status_sk == 'Aktif' ? 'bg-success' : 'bg-danger' }} w-100">
                                            {{ $item->masa_bakti_mulai }} - {{ $item->masa_bakti_selesai }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary w-100">Thn Belum Set</span>
                                    @endif
                                </div>

                                <div class="small">
                                    <div class="fw-bold text-dark" style="font-size: 10px;">No. SK:</div>
                                    <div class="text-muted mb-1 text-truncate" style="max-width: 90px; font-size: 10px;" title="{{ $item->nomor_sk ?? '-' }}">{{ $item->nomor_sk ?? '-' }}</div>
                                    
                                    @if($item->file_sk)
                                        <a href="{{ asset('storage/'.$item->file_sk) }}" target="_blank" class="btn btn-xs btn-outline-info w-100 mt-1" style="font-size: 9px;">
                                            <i class="fa fa-download me-1"></i> Unduh SK
                                        </a>
                                    @endif
                                </div>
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
                                        <form action="{{ route('admin.verifikasi.update', ['type' => 'pengurus_pb', 'id' => $item->id]) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="verify">
                                            <button type="submit" class="btn btn-success btn-sm p-1 px-2" title="Setujui Data">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if($status != 'rejected')
                                        <button type="button" class="btn btn-danger btn-sm p-1 px-2" title="Tolak Data"
                                            onclick="promptTolak('{{ route('admin.verifikasi.update', ['type' => 'pengurus_pb', 'id' => $item->id]) }}')">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    @endif

                                </div>
                            </td>

                            <td class="text-center align-middle">
                                <div class="form-check form-switch d-flex justify-content-center">
                                    <input class="form-check-input account-toggle" type="checkbox" role="switch" 
                                           id="accountSwitch{{ $item->id }}" 
                                           data-id="{{ $item->id }}"
                                           {{ $hasAccount ? 'checked' : '' }}
                                           style="cursor: pointer;">
                                </div>
                                <label class="form-check-label small text-muted" for="accountSwitch{{ $item->id }}" id="labelSwitch{{ $item->id }}">
                                    {{ $hasAccount ? 'Aktif' : 'Nonaktif' }}
                                </label>
                            </td>
                            @endif

                            <td class="text-center align-middle">
                                <div class="d-flex flex-column gap-2">
                                    <a href="{{ route('admin.pengurus-pb.show', $item->id) }}" 
                                       class="btn btn-sm btn-info text-white" 
                                       data-bs-toggle="tooltip" title="Lihat Detail">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.pengurus-pb.edit', $item->id) }}" 
                                       class="btn btn-sm btn-warning text-white" 
                                       data-bs-toggle="tooltip" title="Edit Data">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.pengurus-pb.destroy', $item->id) }}" 
                                          method="POST" class="d-inline delete-form" onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger w-100" 
                                                data-bs-toggle="tooltip" title="Hapus Data">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole(['admin', 'super-admin']) ? '11' : '9' }}" class="text-center text-muted p-5">
                                <i class="fa fa-folder-open fa-3x mb-3 text-secondary opacity-25"></i><br>
                                <h6 class="fw-bold">Belum ada data pengurus yang diinputkan.</h6>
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
        $('.account-toggle').change(function() {
            var pengurusId = $(this).data('id');
            var isActive = $(this).is(':checked');
            var label = $('#labelSwitch' + pengurusId);
            var checkbox = $(this);

            checkbox.prop('disabled', true);
            label.text('Processing...');

            $.ajax({
                url: "{{ route('admin.account.toggle', ['type' => 'pengurus']) }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: pengurusId,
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