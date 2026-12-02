{{-- resources/views/admin/atlet/partials/_table_atlet.blade.php --}}

@php
    $show = fn($v, $dash = '-') => $v !== null && $v !== '' ? $v : $dash;
@endphp

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Id Atlet</th>
                <th>Nama</th>
                <th>Gender</th>
                <th>Cabor</th>
                <th>TTL</th>
                <th>No HP</th>
                <th>Tinggi</th>
                <th>Berat</th>
                <th>Kategori Atlet</th>
                
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($atlets as $atlet)
            <tr>
                <td class="text-center">
                    {{ $loop->iteration + ($atlets->currentPage()-1) * $atlets->perPage() }}
                </td>

                <td class="text-center">{{ $atlet->user?->kode_atlet ?? '-' }}</td>

                <td>{{ $atlet->nama_lengkap }}</td>
                <td class="text-center">{{ ucfirst($atlet->gender) }}</td>

                <td>
                    {{ $atlet->cabor?->nama_cabor ?? '-' }} <br>

                    @php
                        $nomor = $atlet->nomor?->no_cabor;
                        $spesialis = $atlet->spesialis?->spesialis;
                    @endphp

                    @if($nomor || $spesialis)
                        <small class="text-muted">
                            Nomor: {{ $nomor ?? '-' }} {{ $spesialis ?? '' }}
                        </small>
                    @endif
                </td>

                <td>
                    {{ $show($atlet->tempat_lahir) }} <br>
                    <small class="text-muted">
                        {{ $atlet->tanggal_lahir
                            ? \Carbon\Carbon::parse($atlet->tanggal_lahir)->format('d-m-Y')
                            : '-' }}
                    </small>
                </td>

                <td>{{ $show($atlet->no_hp) }}</td>

                <td class="text-center">{{ $atlet->tinggi_badan ? $atlet->tinggi_badan . ' cm' : '-' }}</td>
                <td class="text-center">{{ $atlet->berat_badan ? $atlet->berat_badan . ' kg' : '-' }}</td>

                <td class="text-center">
                    {{ $atlet->kategori->nama_kategori ?? '-' }}
                </td>

                <td class="text-center">
                    <div class="btn-group">

                        <a href="{{ route('admin.atlet.show', $atlet->id) }}"
                           class="btn btn-primary btn-sm" title="Detail">
                            <i class="fa fa-eye"></i>
                        </a>

                        <a href="{{ route('admin.atlet.edit', $atlet->id) }}"
                           class="btn btn-warning btn-sm" title="Edit">
                            <i class="fa fa-edit"></i>
                        </a>

                        <form action="{{ route('admin.atlet.destroy', $atlet->id) }}"
                              method="POST"
                              class="d-inline"
                              data-confirm-delete
                              data-item-name="{{ $atlet->nama_lengkap }}">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm" title="Hapus">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>

                    </div>
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="14" class="text-center text-muted py-3">
                    <i class="fa fa-info-circle me-1"></i> Belum ada data atlet.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3 d-flex justify-content-end">
    {{ $atlets->links('pagination::bootstrap-5') }}
</div>

