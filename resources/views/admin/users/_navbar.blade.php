{{-- resources/views/admin/users/_navbar.blade.php --}}

<ul class="nav nav-tabs mb-4">

    <li class="nav-item">
        <a class="nav-link {{ Request::routeIs('admin.users.*') ? 'active' : '' }}"
           href="{{ route('admin.users.index') }}">
            <i class="fa fa-users me-1"></i> Data Pengguna
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ Request::routeIs('admin.roles.*') ? 'active' : '' }}"
           href="{{ route('admin.roles.index') }}">
            <i class="fa fa-user-shield me-1"></i> Data Role
        </a>
    </li>

</ul>
