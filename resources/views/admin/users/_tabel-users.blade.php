{{-- resources/views/admin/users/_tabel-users.blade.php --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h4 class="card-title mb-0">
            Daftar Pengguna
            @if(request('role'))
                <span class="text-primary"> - {{ strtoupper(request('role')) }}</span>
            @else
                <span class="text-muted"> - SEMUA</span>
            @endif
        </h4>
        
        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('admin.users.index') }}" method="GET" class="m-0">
                @if(request('role'))
                    <input type="hidden" name="role" value="{{ request('role') }}">
                @endif
                
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Cari ID, Nama, Email..." 
                           value="{{ request('search') }}" style="width: 200px;">
                    <button class="btn btn-outline-secondary bg-light" type="submit">
                        <i class="fa fa-search"></i>
                    </button>
                </div>
            </form>

            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm text-nowrap">
                <i class="fa fa-plus"></i> Tambah User
            </a>
        </div>
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-top">
                <thead class="bg-light align-middle">
                    <tr>
                        <th class="text-center" style="width: 5%">No</th>
                        <th style="width: 30%">ID Pengguna</th>
                        <th style="width: 45%">Nama & Email</th>
                        <th class="text-center" style="width: 20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $user)
                        @php 
                            $roleName = $user->getRoleNames()->first() ?? 'user';
                            
                            $badgeColor = match($roleName) {
                                'admin' => 'danger',
                                'pemprov' => 'warning',
                                'atlet' => 'success',
                                'pelatih' => 'info',
                                'pendukung' => 'dark',
                                default => 'secondary'
                            };
                        @endphp

                        <tr>
                            <td class="text-center py-3">{{ ($users->currentPage()-1)*$users->perPage()+$loop->iteration }}</td>
                            
                            <td class="py-3">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark" style="font-size: 1.1em; letter-spacing: 0.5px;">
                                        {{ $user->user_id ?? '-' }}
                                    </span>
                                    
                                    <div class="mt-1">
                                        <span class="badge bg-{{ $badgeColor }} text-white" style="font-size: 10px;">
                                            {{ strtoupper($roleName) }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3">
                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-envelope text-muted me-1" style="font-size: 10px;"></i>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                            </td>

                            <td class="text-center py-3">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.users.edit', ['user' => $user->id, 'role' => request('role')]) }}" 
                                       class="btn btn-sm btn-warning text-white" 
                                       data-bs-toggle="tooltip" title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    @if(Auth::id() != $user->id)
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" 
                                              method="POST" class="d-inline delete-form"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                            @csrf 
                                            @method('DELETE')

                                            <input type="hidden" name="redirect_role" value="{{ request('role') }}">

                                            <button type="submit" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Hapus">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted p-4">Tidak ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 d-flex justify-content-end">
            {{ $users->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>