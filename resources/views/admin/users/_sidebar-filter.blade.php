{{-- resources/views/admin/users/_sidebar-filter.blade.php --}}
<div class="card">
    <div class="card-header py-2 px-3 bg-light">
        <h5 class="card-title text-primary mb-0 fw-bold" style="font-size: 0.9rem;">
            <i class="fas fa-filter me-2"></i> Filter Role
        </h5>
    </div>

    <div class="card-body p-2">
        
        <ul class="nav nav-pills nav-secondary flex-column">
            
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center small py-2 px-3 {{ !request('role') ? 'active' : '' }}" 
                   href="{{ route('admin.users.index') }}">
                    <div class="d-flex align-items-center">
                        <div style="width: 25px; text-align: center;" class="me-2">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="fw-bold">SEMUA USER</span>
                    </div>
                    <span class="badge {{ !request('role') ? 'badge-light text-primary' : 'bg-light text-muted' }}">
                        {{ \App\Models\User::count() }}
                    </span>
                </a>
            </li>

            @foreach($roles as $role)
            <li class="nav-item mt-1">
                <a class="nav-link d-flex justify-content-between align-items-center small py-2 px-3 {{ request('role') == $role->name ? 'active' : '' }}" 
                   href="{{ route('admin.users.index', ['role' => $role->name]) }}">
                    <div class="d-flex align-items-center">
                        <div style="width: 25px; text-align: center;" class="me-2">
                            <i class="fas {{ $role->name == 'admin' ? 'fa-user-shield' : 'fa-user-tag' }}"></i>
                        </div>
                        <span>{{ strtoupper($role->name) }}</span>
                    </div>
                    <span class="badge {{ request('role') == $role->name ? 'badge-light text-primary' : 'bg-light text-muted' }}">
                        {{ \App\Models\User::role($role->name)->count() }}
                    </span>
                </a>
            </li>
            @endforeach

        </ul>

    </div>
</div>