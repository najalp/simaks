{{-- resources/views/admin/users/_sidebar-users.blade.php --}}
<div class="card">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
            
            <ul class="nav nav-pills nav-secondary">
                
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('admin.users.*') && !Request::routeIs('admin.roles.*') ? 'active' : '' }}" 
                       href="{{ route('admin.users.index') }}">
                        <i class="fas fa-users me-2"></i> Data User
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('admin.roles.*') ? 'active' : '' }}" 
                       href="{{ route('admin.roles.index') }}">
                        <i class="fas fa-user-shield me-2"></i> Data Role
                    </a>
                </li>

            </ul>

            <div class="d-flex align-items-center mt-3 mt-md-0 text-muted ms-md-auto">
                <i class="fas fa-info-circle me-2 text-primary"></i>
                <small class="mb-0 fw-bold">
                    Manajemen Akses Sistem
                </small>
            </div>

        </div>
    </div>
</div>