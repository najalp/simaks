{{-- resources/views/admin/kategori_cabor/partials/_table.blade.php --}}
<table class="table table-striped table-hover align-middle">
  <thead class="table-dark text-center">
    <tr>
      <th>No</th>
      <th>Cabor</th>
      <th>Nomor Cabor</th>
      <th>Gender</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($kategoriCabors as $item)
      <tr class="text-center">
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->cabor->nama_cabor ?? '-' }}</td>
        <td class="fw-semibold text-start">{{ $item->nama_kategori }}</td>
        <td>
          <span class="badge bg-{{ $item->cabor->gender === 'putra' ? 'primary' : 'danger' }}">
            {{ ucfirst($item->cabor->gender ?? '-') }}
          </span>
        </td>
        <td>
          <div class="btn-group" role="group">
            <a href="{{ route('admin.kategori-cabor.edit', $item) }}" 
               class="btn btn-warning btn-sm" 
               data-bs-toggle="tooltip"
               title="Edit Data">
              <i class="fa fa-edit"></i>
            </a>

            <form action="{{ route('admin.kategori-cabor.destroy', $item) }}"
                  method="POST"
                  class="d-inline"
                  data-confirm-delete
                  data-item-name="{{ $item->nama_kategori }}">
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
        <td colspan="6" class="text-center text-muted py-3">
          <i class="fa fa-info-circle me-1"></i> Belum ada data kategori.
        </td>
      </tr>
    @endforelse
  </tbody>
</table>

@if (empty($hidePagination))
  <div class="mt-3 d-flex justify-content-end">
    {{ $kategoriCabors->links('pagination::bootstrap-5') }}
  </div>
@endif
