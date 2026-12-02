{{-- resources/views/admin/cabor/partials/_table_cabor.blade.php --}}

<style>
.table-cabor {
    font-size: 0.85rem;    
}
.table-cabor th {
    padding: 6px 10px !important;
}
.table-cabor td {
    padding: 6px 10px !important;
}
.btn-aksi {
    width: 36px;
    height: 36px;
    display: flex !important;
    align-items: center;
    justify-content: center;
    padding: 0 !important;
    border-radius: 6px !important;
}
</style>

<div class="table-responsive">
    <table class="table table-bordered table-hover table-cabor align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th width="50">No</th>
                <th width="80">ID Cabor</th>
                <th>Nama Cabor</th>
                <th width="150">Jumlah Nomor</th>
                <th width="150">Jumlah Spesialis</th>
                <th width="120">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($cabors as $item)
                @php
                    $jumlahNomor = $item->nomors->count();
                    $jumlahSpesialis = $item->nomors->flatMap->spesialis->count();
                @endphp

                <tr class="text-center">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->id }}</td>

                    <td class="text-start fw-semibold">
                        {{ $item->nama_cabor }}
                    </td>

                    <td>{{ $jumlahNomor }}</td>
                    <td>{{ $jumlahSpesialis }}</td>

                    <td>
                        <div class="d-flex justify-content-center gap-1">

                            <a href="{{ route('admin.cabor.show', $item->id) }}"
                                class="btn btn-primary btn-aksi">
                                <i class="fa fa-eye"></i>
                            </a>

                            <button class="btn btn-warning btn-aksi"
                                    onclick='openEditModal(@json($item))'>
                                <i class="fa fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.cabor.destroy', $item->id) }}"
                                method="POST"
                                data-confirm-delete
                                data-item-name="{{ $item->nama_cabor }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-aksi">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">
                        <i class="fa fa-info-circle"></i> Belum ada data cabor.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>
</div>

<div class="mt-3 d-flex justify-content-end">
    {{ $cabors->links('pagination::bootstrap-5') }}
</div>
