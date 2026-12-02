{{-- resources/views/admin/tenaga_pendukung/partials/_table_tenaga_pendukung.blade.php --}}
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th style="width:4%">No</th>
                <th style="width:10%">Foto</th>
                <th style="width:12%">Id</th>
                <th style="width:15%">Nama</th>
                <th style="width:15%">Peran</th>
                <th style="width:18%">Kontak</th>
                <th style="width:10%">Status</th>
                <th style="width:12%">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($items as $item)
                <tr class="text-center">

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <div class="border rounded d-flex justify-content-center align-items-center mx-auto"
                             style="width:60px; height:60px; overflow:hidden;">
                            <img src="{{ $item->foto_url }}"
                                 alt="Foto {{ $item->nama_lengkap }}"
                                 style="width:100%; height:100%; object-fit:cover;">
                        </div>
                    </td>

                    <td class="text-start fw-bold text-primary">
                        {{ $item->kode_pendukung ?? '-' }}
                    </td>

                    <td class="fw-semibold text-start">
                        {{ $item->nama_lengkap }}
                    </td>


                    <td class="text-start">{{ $item->peran ?? '-' }}</td>

                    <td class="text-start">
                        {{ $item->email ?? '-' }} <br>
                        <span class="text-muted small">{{ $item->nomor_hp ?? '-' }}</span>
                    </td>

                    <td>
                        <span class="badge bg-{{ $item->status == 'aktif' ? 'success' : 'secondary' }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>

                    <td>
                        <div class="btn-group">

                            <a href="{{ route('admin.tenaga-pendukung.show', $item) }}"
                               class="btn btn-primary btn-sm"
                               data-bs-toggle="tooltip"
                               title="Lihat Detail">
                                <i class="fa fa-eye"></i>
                            </a>

                            <a href="{{ route('admin.tenaga-pendukung.edit', $item) }}"
                               class="btn btn-warning btn-sm"
                               data-bs-toggle="tooltip"
                               title="Edit Data">
                                <i class="fa fa-edit"></i>
                            </a>

                            <form action="{{ route('admin.tenaga-pendukung.destroy', $item) }}"
                                  method="POST"
                                  data-confirm-delete
                                  data-item-name="{{ $item->nama_lengkap }}"
                                  class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        data-bs-toggle="tooltip"
                                        title="Hapus Data">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-3">
                        <i class="fa fa-info-circle me-1"></i> Belum ada data tenaga pendukung.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if(empty($hidePagination))
    <div class="mt-3 d-flex justify-content-end">
        {{ $items->links('pagination::bootstrap-5') }}
    </div>
@endif
