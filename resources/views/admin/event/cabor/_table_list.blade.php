{{-- resources/views/admin/event/cabor/_table_list.blade.php --}}
@php 
    $groupedCabors = $eventCabors->groupBy('cabor_id');
@endphp

@forelse($groupedCabors as $caborId => $groupItems)
    @php $firstItem = $groupItems->first(); @endphp

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-primary text-white py-2 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-running me-2"></i> {{ $firstItem->cabor->nama_cabor }}
            </h6>
            
            <form action="{{ route('admin.event.cabor.destroy', $firstItem->id) }}" method="POST" onsubmit="return confirm('Hapus seluruh data Cabor {{ $firstItem->cabor->nama_cabor }}? Hati-hati, semua nomor dan atlet terkait akan terhapus.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm py-0 px-2 fw-bold" style="font-size: 11px;">
                    <i class="fas fa-trash me-1"></i> Hapus Cabor
                </button>
            </form>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="bg-light text-center text-uppercase font-weight-bold text-muted small">
                        <tr>
                            <th width="5%">No</th>
                            <th width="35%">Nomor Tanding</th>
                            <th width="35%">Spesialisasi</th>
                            <th width="10%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($groupItems as $ecItem)
                            @foreach($ecItem->nomors as $nm)
                                <tr>
                                    <td class="text-center text-muted fw-bold">{{ $no++ }}</td>
                                    
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $nm->nomor->no_cabor }}</div>
                                        @if($nm->nomor->gender)
                                            <span class="badge bg-light text-secondary border mt-1" style="font-size: 10px;">
                                                {{ ucfirst($nm->nomor->gender) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="ps-3">
                                        @if($nm->spesialis->count() > 0)
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($nm->spesialis as $sp)
                                                    <span class="badge bg-info text-white shadow-sm" style="font-size: 11px;">
                                                        {{ $sp->spesialis->spesialis }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted fst-italic small">- Tidak ada spesialis -</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <span class="badge bg-success rounded-pill">
                                            <i class="fas fa-check-circle me-1"></i> Terdaftar
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <button type="button" class="btn btn-warning btn-sm text-white shadow-sm" 
                                                onclick="editCaborNomor(
                                                    '{{ $ecItem->id }}', 
                                                    '{{ $ecItem->cabor_id }}', 
                                                    '{{ $nm->cabor_nomor_id }}', 
                                                    {{ json_encode($nm->spesialis->pluck('cabor_spesialis_id')->toArray()) }}
                                                )"
                                                data-bs-toggle="tooltip" title="Edit Spesialisasi">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            <form action="{{ route('admin.event.cabor.nomor.destroy', $nm->id) }}" method="POST" onsubmit="return confirm('Hapus nomor {{ $nm->nomor->no_cabor }} beserta spesialisasinya?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm shadow-sm" data-bs-toggle="tooltip" title="Hapus Nomor Ini">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                        
                        @if($groupItems->flatMap->nomors->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center text-muted small fst-italic py-3">
                                    Belum ada nomor tanding yang dipilih untuk cabor ini.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@empty
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5 text-muted">
            <div class="mb-3 opacity-25">
                <i class="fas fa-running fa-4x"></i>
            </div>
            <h5 class="fw-bold">Belum ada Cabang Olahraga</h5>
            <p class="small mb-3">Silakan klik tombol <strong>"Tambah / Input Data"</strong> di pojok kanan atas untuk memulai.</p>
        </div>
    </div>
@endforelse