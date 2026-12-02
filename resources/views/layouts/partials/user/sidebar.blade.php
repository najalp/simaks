{{-- resources/views/layouts/partials/user/sidebar.blade.php --}}

<style>
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 280px;
        background: var(--sidebar-bg);
        box-shadow: 4px 0 15px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        z-index: 1000;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .sidebar.collapsed {
        width: 80px;
    }
    .sidebar-header {
        padding: 25px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--primary-blue);
    }

    .logo-section {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .logo {
        width: 45px;
        height: 45px;
        background: var(--accent-blue);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    .logo-text {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--text-light);
        white-space: nowrap;
        transition: opacity 0.3s ease;
    }

    .sidebar.collapsed .logo-text {
        opacity: 0;
        width: 0;
        overflow: hidden;
    }

    .toggle-btn {
        background: none;
        border: none;
        color: var(--text-light);
        font-size: 1.2rem;
        cursor: pointer;
        transition: transform 0.3s ease;
        padding: 8px;
    }

    .toggle-btn:hover {
        color: var(--light-blue);
        transform: scale(1.1);
    }
    .user-profile {
        padding: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.03);
    }

    .user-profile-content {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-avatar-sidebar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent-blue), var(--light-blue));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        font-weight: 600;
        flex-shrink: 0;
        border: 3px solid rgba(255, 255, 255, 0.2);
    }

    .user-info-sidebar {
        flex: 1;
        min-width: 0;
        transition: opacity 0.3s ease;
    }

    .sidebar.collapsed .user-info-sidebar {
        opacity: 0;
        width: 0;
        overflow: hidden;
    }

    .user-info-sidebar h4 {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-light);
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-info-sidebar p {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin: 0;
    }
    .nav-menu {
        padding: 20px 0;
    }

    .nav-section-title {
        padding: 15px 20px 10px 20px;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: opacity 0.3s ease;
    }

    .sidebar.collapsed .nav-section-title {
        opacity: 0;
        height: 0;
        padding: 0;
        overflow: hidden;
    }

    .nav-item {
        margin: 5px 15px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 14px 18px;
        color: var(--text-muted);
        text-decoration: none;
        border-radius: 10px;
        transition: all 0.3s ease;
        font-weight: 500;
        position: relative;
        font-size: 0.95rem;
    }

    .nav-link i {
        font-size: 1.2rem;
        width: 24px;
        text-align: center;
        flex-shrink: 0;
    }

    .nav-link span {
        transition: opacity 0.3s ease;
        white-space: nowrap;
    }

    .sidebar.collapsed .nav-link span {
        opacity: 0;
        width: 0;
        overflow: hidden;
    }

    .nav-link:hover {
        background: var(--sidebar-hover);
        color: var(--light-blue);
        transform: translateX(5px);
    }

    .nav-link.active {
        background: var(--accent-blue);
        color: white;
        box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    }

    .nav-link.active i {
        color: white;
    }

    .nav-link.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 60%;
        background: white;
        border-radius: 0 4px 4px 0;
    }

    .nav-badge {
        background: #e74c3c;
        color: white;
        font-size: 0.7rem;
        padding: 2px 8px;
        border-radius: 10px;
        margin-left: auto;
        font-weight: 600;
    }

    .sidebar.collapsed .nav-badge {
        display: none;
    }
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        z-index: 999;
        backdrop-filter: blur(3px);
    }

    .sidebar-overlay.show {
        display: block;
    }
    @media (max-width: 992px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .sidebar.collapsed {
            width: 280px;
        }
    }
    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }
</style>
<aside class="sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <div class="logo-section">
            <div class="logo">
                <i class="fas fa-shield-alt"></i>
            </div>
            <span class="logo-text">SIPORA</span>
        </div>
        <button class="toggle-btn" id="toggleSidebar">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    <div class="user-profile">
        <div class="user-profile-content">
            <div class="user-avatar-sidebar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="user-info-sidebar">
                <h4>{{ Auth::user()->name }}</h4>
                <p>{{ ucfirst(Auth::user()->getRoleNames()->first() ?? 'Admin') }}</p>
            </div>
        </div>
    </div>
    <nav class="nav-menu">
        <div class="nav-section-title">Dashboard</div>
        <div class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </div>
        <div class="nav-section-title">Master Data</div>

        <div class="nav-item">
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Pengguna</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                <i class="fas fa-user-shield"></i>
                <span>Role & Permission</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.cabor.index') }}" class="nav-link {{ request()->routeIs('admin.cabor.*') ? 'active' : '' }}">
                <i class="fas fa-running"></i>
                <span>Cabang Olahraga</span>
            </a>
        </div>
        <div class="nav-section-title">Manajemen</div>

        <div class="nav-item">
            <a href="{{ route('admin.atlet.index') }}" class="nav-link {{ request()->routeIs('admin.atlet.*') ? 'active' : '' }}">
                <i class="fas fa-user-athlete"></i>
                <span>Atlet</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.pelatih.index') }}" class="nav-link {{ request()->routeIs('admin.pelatih.*') ? 'active' : '' }}">
                <i class="fas fa-chalkboard-teacher"></i>
                <span>Pelatih</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.wasit.index') }}" class="nav-link {{ request()->routeIs('admin.wasit.*') ? 'active' : '' }}">
                <i class="fas fa-whistle"></i>
                <span>Wasit</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.tenaga-pendukung.index') }}" class="nav-link {{ request()->routeIs('admin.tenaga-pendukung.*') ? 'active' : '' }}">
                <i class="fas fa-user-nurse"></i>
                <span>Tenaga Pendukung</span>
            </a>
        </div>
        <div class="nav-section-title">Event & Kompetisi</div>

        <div class="nav-item">
            <a href="{{ route('admin.event.index') }}" class="nav-link {{ request()->routeIs('admin.event.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i>
                <span>Event</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.kompetitor.index') }}" class="nav-link {{ request()->routeIs('admin.kompetitor.*') ? 'active' : '' }}">
                <i class="fas fa-medal"></i>
                <span>Kompetitor</span>
            </a>
        </div>
        <div class="nav-section-title">Sport Science</div>

        <div class="nav-item">
            <a href="{{ route('admin.tes.index') }}" class="nav-link {{ request()->routeIs('admin.tes.index') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i>
                <span>Manajemen Tes</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.hasil-tests.index') }}" class="nav-link {{ request()->routeIs('admin.hasil-tests.*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                <span>Hasil Tes</span>
                <span class="nav-badge">New</span>
            </a>
        </div>
        <div class="nav-section-title">Konten Website</div>

        <div class="nav-item">
            <a href="{{ route('admin.artikel.index') }}" class="nav-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i>
                <span>Artikel & Berita</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.homepage.index') }}" class="nav-link {{ request()->routeIs('admin.homepage.*') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Homepage</span>
            </a>
        </div>
        <div class="nav-section-title">Pengaturan</div>

        <div class="nav-item">
            <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Pengaturan Sistem</span>
            </a>
        </div>
    </nav>
</aside>
<div class="sidebar-overlay" id="sidebarOverlay"></div>