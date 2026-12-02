{{-- resources/views/layouts/partials/admin/sidebar.blade.php --}}

@php
    $siteSetting = \App\Models\SiteSetting::first();
    
    $logoPath = $siteSetting && $siteSetting->logo 
                ? asset('web/img/' . $siteSetting->logo) 
                : asset('admin/assets/img/kaiadmin/logo_light.svg');
                
    $siteName = $siteSetting && $siteSetting->site_name 
                ? $siteSetting->site_name 
                : 'SIMAKS';
                
    $showLogoText = $siteSetting && $siteSetting->show_logo_text;
@endphp

<div class="sidebar" data-background-color="dark">
  <div class="sidebar-logo">
    <div class="logo-header" data-background-color="dark">
      <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center">
        <img src="{{ $logoPath }}" alt="navbar brand" class="navbar-brand" style="max-height: 35px; width: auto;" />
        
        @if($showLogoText)
            <span class="text-white fw-bold ms-2" style="font-size: 16px; letter-spacing: 1px;">
                {{ strtoupper($siteName) }}
            </span>
        @endif
      </a>
      <div class="nav-toggle">
        <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
        <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
      </div>
      <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
    </div>
  </div>

  <div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">
      <ul class="nav nav-secondary">
        
        @php
            $user = auth()->user();
            $menus = collect([]); 

            if(class_exists('\App\Models\Menu')) {
                
                if ($user->hasRole('admin')) {
                    $menus = \App\Models\Menu::where('is_active', true)
                                ->orderBy('order', 'asc')
                                ->get();
                } 
                
                else {
                    $userRoleIds = $user->roles->pluck('id')->toArray();
                    
                    if(count($userRoleIds) > 0) {
                        $menus = \App\Models\Menu::whereHas('roles', function($q) use ($userRoleIds) {
                                        $q->whereIn('roles.id', $userRoleIds);
                                    })
                                    ->where('is_active', true)
                                    ->orderBy('order', 'asc')
                                    ->get();
                    }
                }
            }
        @endphp

        @foreach($menus as $menu)
            @if($menu->is_section)
                <li class="nav-section">
                    <span class="sidebar-mini-icon"><i class="{{ $menu->icon ?? 'fa fa-ellipsis-h' }}"></i></span>
                    <h4 class="text-section">{{ strtoupper($menu->name) }}</h4>
                </li>

            @else
                <li class="nav-item {{ Request::routeIs($menu->route.'*') ? 'active' : '' }}">
                    <a href="{{ Route::has($menu->route) ? route($menu->route, $menu->route_param ? ['tab' => $menu->route_param] : []) : '#' }}">
                        <i class="{{ $menu->icon }}"></i>
                        <p>{{ $menu->name }}</p>
                    </a>
                </li>
            @endif
        @endforeach

        @if($menus->isEmpty())
            <li class="nav-item">
                <a href="#">
                    <i class="fas fa-exclamation-circle text-danger"></i>
                    <p>Tidak ada akses menu</p>
                </a>
            </li>
        @endif

      </ul>
    </div>
  </div>
</div>