{{-- resources/views/admin/parameter_test/partials/_table.blade.php --}}
@if($parameterTests->isEmpty())
  <div class="text-center text-muted py-5">
    <i class="fa fa-info-circle me-1"></i> Tidak ada parameter untuk kategori ini.
  </div>
@else
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle mt-2">
      <thead class="table-dark text-center">
        <tr>
          <th width="5%">No</th>
          <th>Nama Parameter</th>
          <th width="15%">Satuan</th>
          <th width="20%">Tipe Input</th>
          <th width="10%">Urutan</th>
          <th width="15%">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($parameterTests as $item)
          <tr class="text-center">
            <td>{{ $loop->iteration }}</td>
            <td class="text-start fw-semibold">{{ $item->nama_parameter }}</td>
            <td>{{ $item->satuan ?? '-' }}</td>
            <td>
              <span class="badge bg-secondary">{{ ucfirst($item->tipe_input) }}</span>
            </td>
            <td>{{ $item->urutan ?? '-' }}</td>
            <td>
              <div class="btn-group" role="group">
                {{-- Tombol Edit --}}
                <a href="{{ route('admin.parameter-tests.edit', $item->id) }}"
                   class="btn btn-warning btn-sm"
                   data-bs-toggle="tooltip"
                   title="Edit Data">
                  <i class="fa fa-edit"></i>
                </a>

                {{-- Tombol Hapus (SweetAlert2 global) --}}
                <form action="{{ route('admin.parameter-tests.destroy', $item->id) }}"
                      method="POST"
                      data-confirm-delete
                      data-item-name="{{ $item->nama_parameter }}"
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
        @endforeach
      </tbody>
    </table>
  </div>
@endif

@push('scripts')
<script>
  // Tooltips (safety: in case partial included separately)
  document.addEventListener('DOMContentLoaded', () => {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(el => new bootstrap.Tooltip(el));
  });
</script>
@endpush
