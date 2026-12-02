{{-- resources/views/admin/wasit/partials/_table_wasit.blade.php --}}

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th style="width:4%">No</th>
                <th style="width:10%">Foto</th>
                <th style="width:18%">Nama Lengkap</th>
                <th style="width:10%">NIK</th>
                <th style="width:12%">Email</th>
                <th style="width:8%">Gender</th>
                <th style="width:10%">Cabor</th>
                <th style="width:12%">Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse ($wasits as $item)
            <tr class="text-center">

                {{-- Nomor --}}
                <td>{{ $loop->iteration }}</td>

                <td>
                    <div class="border rounded d-flex justify-content-center align-items-center mx-auto"
                         style="width:60px; height:60px; overflow:hidden;">
                        <img src="{{ $item->foto_url }}"
                             alt="Foto {{ $item->nama_lengkap }}"
                             style="width:100%; height:100%; object-fit:cover;">
                    </div>
                </td>

                <td class="fw-semibold text-start">
                    {{ $item->nama_lengkap }}
                </td>

                <td class="text-start">
                    {{ $item->nik ?? '-' }}
                </td>

                <td class="text-start">
                    {{ $item->email ?? '-' }}
                </td>

                <td>
                    <span class="badge bg-{{ $item->gender === 'putra' ? 'primary' : 'danger' }}">
                        {{ ucfirst($item->gender) }}
                    </span>
                </td>

                <td class="text-start">
                    {{ $item->cabor->nama_cabor ?? '-' }}
                </td>

                <td>
                    <div class="btn-group" role="group">

                        <a href="{{ route('admin.wasit.show', $item) }}"
                           class="btn btn-primary btn-sm"
                           data-bs-toggle="tooltip"
                           title="Lihat Detail">
                            <i class="fa fa-eye"></i>
                        </a>

                        <a href="{{ route('admin.wasit.edit', $item) }}"
                           class="btn btn-warning btn-sm"
                           data-bs-toggle="tooltip"
                           title="Edit Data">
                            <i class="fa fa-edit"></i>
                        </a>

                        <form action="{{ route('admin.wasit.destroy', $item) }}"
                              method="POST"
                              data-confirm-delete
                              data-item-name="{{ $item->nama_lengkap }}"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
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
                    <i class="fa fa-info-circle me-1"></i> Belum ada data wasit.
                </td>
            </tr>
        @endforelse

        </tbody>
    </table>
</div>

@if (empty($hidePagination))
    <div class="mt-3 d-flex justify-content-end">
        {{ $wasits->links('pagination::bootstrap-5') }}
    </div>
@endif
