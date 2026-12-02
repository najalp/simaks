{{-- resources/views/admin/event/_table.blade.php --}}
<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h4 class="card-title fw-bold text-dark mb-0">Daftar Event Kejuaraan</h4>
            
            @if(!auth()->user()->hasRole('atlet'))
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.event.create') }}" class="btn btn-primary btn-sm shadow-sm" style="border-radius: 4px;">
                    <i class="fa fa-plus me-1"></i> Buat Event Baru
                </a>
            </div>
            @endif
        </div>
    </div>
    
    <div class="card-body px-0 pb-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="bg-light text-center text-uppercase font-weight-bold text-muted small">
                    <tr>
                        <th width="5%">No</th>
                        <th width="30%" class="text-start ps-4">Profil Event</th>
                        <th width="20%" class="text-start">Jadwal Pelaksanaan</th>
                        <th width="15%" class="text-center">Statistik Lomba</th>
                        <th width="15%" class="text-center">Status & Verifikasi</th>
                        
                        @if(auth()->user()->hasRole('admin'))
                            <th width="10%" class="text-center">Verifikasi</th>
                        @endif
                        
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td class="text-center text-muted fw-bold">{{ $loop->iteration + (($events->currentPage() - 1) * $events->perPage()) }}</td>
                            
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="me-3 position-relative" style="width: 60px; height: 60px; flex-shrink: 0;">
                                        @if($event->gambar_event)
                                            <img src="{{ asset('storage/'.$event->gambar_event) }}" class="rounded border shadow-sm" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="rounded bg-secondary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 100%; height: 100%;">
                                                <i class="fas fa-calendar fa-lg"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark">{{ $event->nama_event }}</h6>
                                        <div class="small text-muted mt-1">
                                            <i class="fas fa-tag me-1"></i> {{ $event->jenis->nama_jenis ?? 'Umum' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-start">
                                <div class="fw-bold text-dark font-size-12">
                                    {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}
                                </div>
                                <div class="small text-muted">
                                    s/d {{ \Carbon\Carbon::parse($event->tanggal_selesai)->format('d M Y') }}
                                </div>
                                @if(\Carbon\Carbon::now()->between($event->tanggal_mulai, $event->tanggal_selesai))
                                    <span class="badge bg-success mt-1" style="font-size: 10px;">Berlangsung</span>
                                @elseif(\Carbon\Carbon::now()->gt($event->tanggal_selesai))
                                    <span class="badge bg-secondary mt-1" style="font-size: 10px;">Selesai</span>
                                @else
                                    <span class="badge bg-info mt-1" style="font-size: 10px;">Akan Datang</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <div class="text-center" title="Total Cabor yang Dipertandingkan">
                                        <span class="badge bg-light text-dark border">{{ $event->total_cabor }}</span>
                                        <div class="small text-muted" style="font-size: 9px;">Cabor</div>
                                    </div>
                                    <div class="text-center" title="Total Peserta Terdaftar">
                                        <span class="badge bg-light text-dark border">{{ $event->total_atlet }}</span>
                                        <div class="small text-muted" style="font-size: 9px;">Atlet</div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-center">
                                @php
                                    $status = $event->status_verifikasi ?? 'pending'; 
                                    $verifier = $event->verification->verifier->name ?? 'Admin';
                                @endphp
                                @if($status == 'verified')
                                    <span class="badge bg-success rounded-pill mb-1"><i class="fa fa-check-circle me-1"></i> Valid</span>
                                    <div class="text-muted fst-italic" style="font-size: 10px;">Oleh: {{ $verifier }}</div>
                                @elseif($status == 'rejected')
                                    <span class="badge bg-danger rounded-pill mb-1"><i class="fa fa-times-circle me-1"></i> Ditolak</span>
                                    <div class="text-muted fst-italic" style="font-size: 10px;">Oleh: {{ $verifier }}</div>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill"><i class="fa fa-clock me-1"></i> Pending</span>
                                @endif
                            </td>

                            @if(auth()->user()->hasRole('admin'))
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    @if($status != 'verified')
                                        <form action="{{ route('admin.verifikasi.update', ['type' => 'event', 'id' => $event->id]) }}" method="POST">
                                            @csrf <input type="hidden" name="action" value="verify">
                                            <button type="submit" class="btn btn-success btn-sm p-1 px-2" title="Setujui"><i class="fa fa-check"></i></button>
                                        </form>
                                    @endif
                                    @if($status != 'rejected')
                                        <button type="button" class="btn btn-danger btn-sm p-1 px-2" onclick="promptTolak('{{ route('admin.verifikasi.update', ['type' => 'event', 'id' => $event->id]) }}')"><i class="fa fa-times"></i></button>
                                    @endif
                                </div>
                            </td>
                            @endif

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    
                                    <a href="{{ route('admin.event.show', $event->id) }}" class="btn btn-sm btn-info text-white shadow-sm" title="Lihat & Kelola Event">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    
                                    @if(!auth()->user()->hasRole('atlet'))
                                        <a href="{{ route('admin.event.edit', $event->id) }}" class="btn btn-sm btn-warning text-white shadow-sm" title="Edit Profil Event">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.event.destroy', $event->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus event ini? Semua data terkait (cabor, pendaftaran peserta, hasil medali) akan ikut terhapus permanen.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger shadow-sm" title="Hapus Event">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole('admin') ? '7' : '6' }}" class="text-center p-5 text-muted">
                                <div class="mb-3"><i class="fas fa-calendar-times fa-3x opacity-25"></i></div>
                                Belum ada data event terkait.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 px-4 pb-3 d-flex justify-content-end">
            {{ $events->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script>
    function promptTolak(url) {
        let catatan = prompt("Masukkan alasan penolakan (Wajib diisi):", "Data Event Tidak Valid");
        if (catatan != null && catatan.trim() !== "") {
            let form = document.createElement('form'); form.method = 'POST'; form.action = url;
            let csrf = document.createElement('input'); csrf.type='hidden'; csrf.name='_token'; csrf.value='{{ csrf_token() }}'; form.appendChild(csrf);
            let act = document.createElement('input'); act.type='hidden'; act.name='action'; act.value='reject'; form.appendChild(act);
            let note = document.createElement('input'); note.type='hidden'; note.name='catatan'; note.value=catatan; form.appendChild(note);
            document.body.appendChild(form); form.submit();
        } else if (catatan !== null) {
            alert("Alasan penolakan tidak boleh kosong!");
        }
    }
</script>