<header id="header" class="header d-flex align-items-center fixed-top">
  <div class="container-fluid container-xl position-relative d-flex align-items-center">

    <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto">
      @if($site_settings->logo)
        <img src="{{ asset('web/img/' . $site_settings->logo) }}" alt="{{ $site_settings->site_name }}">
      @endif
      
      @if($site_settings->show_logo_text)
        <h1 class="sitename">{{ $site_settings->site_name ?? 'Kuningan 2' }}</h1>
      @endif
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        @php
          $menus = $site_settings->getActiveMenus();
        @endphp

        @foreach($menus as $menu)
          @if(isset($menu['children']) && count($menu['children']) > 0)
            <li class="dropdown">
              <a href="{{ $menu['url'] ?? '#' }}">
                <span>{{ $menu['label'] }}</span> 
                <i class="bi bi-chevron-down toggle-dropdown"></i>
              </a>
              <ul>
                @foreach($menu['children'] as $child)
                  <li>
                    <a href="{{ $child['url'] ?? '#' }}">{{ $child['label'] }}</a>
                  </li>
                @endforeach
              </ul>
            </li>
          @else
            <li>
              <a href="{{ $menu['url'] ?? '#' }}" 
                 class="{{ request()->is(ltrim($menu['url'] ?? '', '/')) ? 'active' : '' }}">
                {{ $menu['label'] }}
              </a>
            </li>
          @endif
        @endforeach
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

    @guest
        <a class="btn-getstarted" href="{{ route('login') }}">Login</a>
    @else
        <a class="btn-getstarted" href="{{ route('dashboard') }}">Dashboard</a>
    @endauth

  </div>
</header>