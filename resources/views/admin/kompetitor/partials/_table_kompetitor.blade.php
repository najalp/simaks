{{-- resources/views/admin/kompetitor/partials/_table_atlet.blade.php --}}

<style>
    .table-compact th,
    .table-compact td {
        padding: 6px 8px !important;
        font-size: 12px !important;
    }

    .table-compact th {
        text-transform: uppercase;
        font-size: 11px !important;
        letter-spacing: 0.5px;
    }

    .btn-xxs {
        padding: 2px 5px !important;
        font-size: 10px !important;
        border-radius: 4px !important;
    }
</style>

@php
    $show = fn($v, $dash = '-') => $v !== null && $v !== '' ? $v : $dash;
@endphp

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle table-compact">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Gender</th>
                <th>Cabor</th>
                <th>Nomor</th>
                <th>Spesialis</th>
                <th>Tgl Lahir</th>
                <th>Tempat</th>
                <th>No HP</th>
                <th>Tinggi</th>
                <th>Berat</th>
                <th>Prov</th>
                <th>Kab</th>
                <th>Kec</th>
                <th>Desa</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($kompetitors as $k)
            <tr>
                <td class="text-center">
                    {{ $loop->iteration + ($kompetitors->currentPage()-1) * $kompetitors->perPage() }}
                </td>

                <td>{{ $k->nama_lengkap }}</td>
                <td class="text-center">{{ ucfirst($k->gender) }}</td>

                <td>{{ $k->cabor?->nama_cabor ?? '-' }}</td>
                <td class="text-center">{{ $k->nomor?->no_cabor ?? '-' }}</td>
                <td>{{ $k->spesialis?->spesialis ?? '-' }}</td>

                <td class="text-center">{{ $show($k->tanggal_lahir) }}</td>
                <td>{{ $show($k->tempat_lahir) }}</td>
                <td class="text-center">{{ $show($k->no_hp) }}</td>

                <td class="text-center">{{ $k->tinggi_badan ? $k->tinggi_badan . ' cm' : '-' }}</td>
                <td class="text-center">{{ $k->berat_badan ? $k->berat_badan . ' kg' : '-' }}</td>

                <td>{{ $k->provinsi?->nama ?? $show($k->provinsi_kode) }}</td>
                <td>{{ $k->kabupaten?->nama ?? $show($k->kabupaten_kode) }}</td>
                <td>{{ $k->kecamatan?->nama ?? $show($k->kecamatan_kode) }}</td>
                <td>{{ $k->desa?->nama ?? $show($k->desa_kode) }}</td>

                <td class="text-center">
                    <div class="btn-group">

                        <a href="{{ route('admin.kompetitor.show', $k->id) }}"
                           class="btn btn-primary btn-xxs"
                           title="Detail">
                            <i class="fa fa-eye"></i>
                        </a>

                        <a href="{{ route('admin.kompetitor.edit', $k->id) }}"
                           class="btn btn-warning btn-xxs"
                           title="Edit">
                            <i class="fa fa-edit"></i>
                        </a>

                        <form action="{{ route('admin.kompetitor.destroy', $k->id) }}"
                              method="POST"
                              class="d-inline"
                              data-confirm-delete
                              data-item-name="{{ $k->nama_lengkap }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-xxs" title="Hapus">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="16" class="text-center text-muted py-3">
                    <i class="fa fa-info-circle me-1"></i> Belum ada data kompetitor.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3 d-flex justify-content-end">
    {{ $kompetitors->links('pagination::bootstrap-5') }}
</div>
