{{-- resources/views/components/user/header.blade.php --}}
<style>
    .header {
        height: var(--header-height);
        background: white;
        border-bottom: 1px solid var(--border-color);
        position: fixed;
        top: 0;
        right: 0;
        left: var(--sidebar-width);
        z-index: 100;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 30px;
    }

    .header-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .header-notification {
        position: relative;
        width: 40px;
        height: 40px;
        background: var(--light-bg);
        border: none;
        border-radius: 10px;
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .header-notification:hover {
        background: var(--border-color);
        color: var(--text-primary);
    }

    .notification-badge {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 8px;
        height: 8px;
        background: #ef4444;
        border: 2px solid white;
        border-radius: 50%;
    }

    .header-user {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 12px;
        background: var(--light-bg);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .header-user:hover {
        background: var(--border-color);
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--accent-color);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.1rem;
        border: 2px solid white;
    }

    .user-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .user-name {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-primary);
        line-height: 1;
    }

    .user-role {
        font-size: 0.75rem;
        color: var(--text-secondary);
        line-height: 1;
    }

    @media (max-width: 768px) {
        .header {
            left: 0;
            padding: 0 20px;
        }

        .header-title {
            font-size: 1.2rem;
        }

        .user-info {
            display: none;
        }
    }
</style>

<header class="header">
    <h1 class="header-title">@yield('page-title')</h1>
    
    <div class="header-actions">
        <button class="header-notification" title="Notifikasi">
            <i class="fas fa-bell"></i>
            <span class="notification-badge"></span>
        </button>
        
        <div class="header-user">
            @php
                $user = Auth::user();
                $userName = $user->name;
                
                if ($user->role === 'atlet' && $user->atlet) {
                    $userName = $user->atlet->nama_lengkap;
                } elseif ($user->role === 'pelatih' && $user->pelatih) {
                    $userName = $user->pelatih->nama_lengkap;
                } elseif ($user->role === 'tenaga_pendukung' && $user->tenagaPendukung) {
                    $userName = $user->tenagaPendukung->nama_lengkap;
                } elseif ($user->role === 'wasit' && $user->wasit) {
                    $userName = $user->wasit->nama_lengkap;
                } elseif ($user->role === 'pemprov' && $user->pemprov) {
                    $userName = $user->pemprov->nama_lengkap ?? $user->name;
                }
                $initials = '';
                $nameParts = explode(' ', $userName);
                if (count($nameParts) >= 2) {
                    $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
                } else {
                    $initials = strtoupper(substr($userName, 0, 2));
                }
            @endphp
            
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="user-info">
                <span class="user-name">{{ $userName }}</span>
                <span class="user-role">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</span>
            </div>
        </div>
    </div>
</header>