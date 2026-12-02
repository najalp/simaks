{{-- resources/views/admin/roles/_tabel-roles.blade.php --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title">Daftar Hak Akses (Role)</h4>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Tambah Role
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-top">
                <thead class="bg-light align-middle">
                    <tr>
                        <th class="text-center" style="width: 5%">No</th>
                        <th style="width: 25%">Nama Role</th>
                        <th style="width: 20%">Guard Name</th>
                        <th style="width: 25%">Tanggal Dibuat</th>
                        <th class="text-center" style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $index => $role)
                        <tr>
                            <td class="text-center py-3">{{ ($roles->currentPage()-1)*$roles->perPage()+$loop->iteration }}</td>
                            <td class="py-3">
                                <div class="fw-bold text-dark">{{ strtoupper($role->name) }}</div>
                                <small class="text-muted">ID: {{ $role->id }}</small>
                            </td>
                            <td class="py-3">
                                <span class="badge badge-black">{{ $role->guard_name }}</span>
                            </td>
                            <td class="py-3">
                                {{ $role->created_at->format('d F Y H:i') }}
                            </td>
                            <td class="text-center py-3">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.roles.edit', $role->id) }}" 
                                       class="btn btn-sm btn-warning text-white" 
                                       data-bs-toggle="tooltip" title="Edit Role">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    @if($role->name !== 'admin')
                                        <form action="{{ route('admin.roles.destroy', $role->id) }}" 
                                              method="POST" class="d-inline delete-form">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                    data-bs-toggle="tooltip" title="Hapus Role">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted p-4">Belum ada data role.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-end">
            {{ $roles->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>