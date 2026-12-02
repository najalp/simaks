{{-- resources/views/admin/menus/_table.blade.php --}}
<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-header bg-white py-3">
        <h4 class="card-title fw-bold text-dark mb-0">Daftar Menu Dinamis</h4>
    </div>
    
    <div class="card-body px-0 pb-0">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="bg-light text-center text-uppercase font-weight-bold text-muted small">
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 20%" class="text-start ps-3">Section / Group</th> {{-- KOLOM BARU --}}
                        <th style="width: 5%">Icon</th>
                        <th style="width: 25%" class="text-start ps-3">Nama Menu</th>
                        <th style="width: 25%" class="text-start">Akses Role</th>
                        <th style="width: 8%">Urut</th>
                        <th style="width: 12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $currentSection = '-'; 
                    @endphp

                    @forelse ($menus as $menu)
                        @php
                            $rowClass = '';
                            if($menuEdit && $menuEdit->id == $menu->id) {
                                $rowClass = 'table-warning'; 
                            } elseif ($menu->is_section) {
                                $rowClass = 'table-light fw-bold'; 
                                $currentSection = $menu->name; 
                            }
                        @endphp

                        <tr class="{{ $rowClass }}">
                            <td class="text-center py-3 text-muted small">
                                {{ ($menus->currentPage()-1) * $menus->perPage() + $loop->iteration }}
                            </td>

                            <td class="ps-3">
                                @if($menu->is_section)
                                    <span class="text-uppercase text-primary fw-bold letter-spacing-1">
                                        {{ $menu->name }}
                                    </span>
                                @else
                                    <span class="text-muted opacity-25 ms-2">
                                        <i class="fas fa-level-up-alt fa-rotate-90"></i>
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($menu->is_section)
                                    <i class="fas fa-folder-open text-secondary opacity-50"></i>
                                @elseif($menu->icon) 
                                    <i class="{{ $menu->icon }} text-dark"></i> 
                                @else 
                                    - 
                                @endif
                            </td>

                            <td class="ps-3">
                                @if($menu->is_section)
                                    <span class="text-muted small fst-italic">(Header Group)</span>
                                @else
                                    <div class="fw-bold text-dark">
                                        {{ $menu->name }}
                                    </div>
                                    @if($menu->route)
                                        <div class="d-flex align-items-center mt-1">
                                            <code class="text-muted small me-2">{{ $menu->route }}</code>
                                            @if($menu->route_param) 
                                                <span class="badge bg-light text-primary border border-primary p-1" style="font-size: 9px;">
                                                    tab={{ $menu->route_param }}
                                                </span> 
                                            @endif
                                        </div>
                                    @endif
                                @endif
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge bg-primary bg-opacity-75 text-white" style="font-size: 9px;">ADMIN</span>

                                    @foreach($menu->roles as $role)
                                        @if($role->name !== 'admin')
                                            <span class="badge bg-light text-dark border" style="font-size: 9px;">
                                                {{ strtoupper($role->name) }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>

                            <td class="text-center fw-bold text-secondary">
                                {{ $menu->order }}
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.menus.edit', $menu->id) }}" class="btn btn-sm btn-warning text-white shadow-sm" title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger shadow-sm" title="Hapus">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center p-5 text-muted">Belum ada data menu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3 px-4 pb-3 d-flex justify-content-end">
            {{ $menus->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>