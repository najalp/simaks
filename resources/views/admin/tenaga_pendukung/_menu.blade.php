{{-- resources/views/admin/tenaga_pendukung/_menu.blade.php --}}
<div class="card mb-0 border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-body p-3">
        <ul class="nav nav-pills nav-secondary d-flex flex-wrap gap-2">
            
            <li class="nav-item flex-fill" style="min-width: 250px;">
                <a class="nav-link w-100 text-center fw-bold {{ $activeTab == 'data' ? 'active' : 'bg-light text-dark' }}"
                   href="{{ route('admin.tenaga-pendukung.index', ['tab' => 'data']) }}"
                   style="border-radius: 6px; padding: 12px !important;">
                    <i class="fas fa-users-cog me-2"></i> Data Tenaga Pendukung
                </a>
            </li>

            <li class="nav-item flex-fill" style="min-width: 250px;">
                <a class="nav-link w-100 text-center fw-bold {{ $activeTab == 'peran' ? 'active' : 'bg-light text-dark' }}"
                   href="{{ route('admin.tenaga-pendukung.index', ['tab' => 'peran']) }}"
                   style="border-radius: 6px; padding: 12px !important;">
                    <i class="fas fa-sitemap me-2"></i> Peran & Tim Pendukung
                </a>
            </li>

        </ul>
    </div>
</div>