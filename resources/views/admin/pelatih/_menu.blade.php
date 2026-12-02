{{-- resources/views/admin/pelatih/_menu.blade.php --}}
<div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-body p-3">
        <ul class="nav nav-pills nav-secondary d-flex flex-wrap gap-2">
            
            <li class="nav-item flex-fill" style="min-width: 250px;">
                <a class="nav-link w-100 text-center fw-bold {{ $activeTab == 'data' ? 'active' : 'bg-light text-dark' }}"
                   href="{{ route('admin.pelatih.index', ['tab' => 'data']) }}"
                   style="border-radius: 6px; padding: 12px !important;">
                    <i class="fas fa-users-cog me-2"></i> Data Pelatih Utama
                </a>
            </li>

            <li class="nav-item flex-fill" style="min-width: 250px;">
                <a class="nav-link w-100 text-center fw-bold {{ $activeTab == 'lisensi' ? 'active' : 'bg-light text-dark' }}"
                   href="{{ route('admin.pelatih.index', ['tab' => 'lisensi']) }}"
                   style="border-radius: 6px; padding: 12px !important;">
                    <i class="fas fa-certificate me-2"></i> Master Tingkat Lisensi
                </a>
            </li>

        </ul>
    </div>
</div>