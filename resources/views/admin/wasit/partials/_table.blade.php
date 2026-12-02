{{-- resources/views/admin/wasit/partials/_table.blade.php --}}
<div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0 w-100">
    <thead class="table-dark text-center">
      <tr>
        <th style="width:4%">No</th>
        <th style="width:10%">Foto</th>
        <th style="width:22%">Nama Lengkap</th>
        <th style="width:18%">Email</th>
        <th style="width:8%">Gender</th>
        <th style="width:14%">Lisensi</th>
        <th style="width:10%">Tingkat</th>
        <th style="width:10%">Pengalaman</th>
        <th style="width:10%">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($wasits as $index => $item)
        <tr class="text-center">
          {{-- NO --}}
          <td>
            @if(method_exists($wasits, 'firstItem'))
                {{ $wasits->firstItem() + $index }}
            @else
                {{ $loop->iteration }}
            @endif
        </td>

          {{-- FOTO --}}
          <td>
            <div class="border rounded d-flex justify-content-center align-items-center mx-auto"
                 style="width:60px; height:60px; overflow:hidden;">
              <img src="{{ $item->foto_url }}" 
                   alt="Foto {{ $item->nama_lengkap }}" 
                   style="width:100%; height:100%; object-fit:cover;">
            </div>
          </td>

          {{-- NAMA --}}
          <td class="fw-semibold text-start">{{ $item->nama_lengkap }}</td>

          {{-- EMAIL --}}
          <td class="text-start">{{ $item->email ?? $item->user->email ?? '-' }}</td>

          {{-- GENDER --}}
          <td>
            <span class="badge bg-{{ $item->gender === 'putra' ? 'primary' : 'danger' }}">
              {{ ucfirst($item->gender) }}
            </span>
          </td>

          {{-- LISENSI --}}
          <td>{{ $item->lisensi ?? '-' }}</td>

          {{-- TINGKAT --}}
          <td>{{ $item->tingkat ?? '-' }}</td>

          {{-- PENGALAMAN --}}
          <td>{{ $item->pengalaman_tahun ? $item->pengalaman_tahun . ' Tahun' : '-' }}</td>

          {{-- AKSI --}}
          <td>
            <div class="btn-group" role="group">
              {{-- Detail --}}
              <a href="{{ route('admin.wasit.show', $item) }}"
                 class="btn btn-primary btn-sm"
                 data-bs-toggle="tooltip"
                 title="Lihat Detail">
                <i class="fa fa-eye"></i>
              </a>

              {{-- Edit --}}
              <a href="{{ route('admin.wasit.edit', $item) }}"
                 class="btn btn-warning btn-sm"
                 data-bs-toggle="tooltip"
                 title="Edit Data">
                <i class="fa fa-edit"></i>
              </a>

              {{-- Delete --}}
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
          <td colspan="9" class="text-center text-muted py-3">
            <i class="fa fa-info-circle me-1"></i> Belum ada data wasit.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- PAGINATION --}}
@if (empty($hidePagination))
  <div class="mt-3 d-flex justify-content-end">
    {{ $wasits->links('pagination::bootstrap-5') }}
  </div>
@endif
