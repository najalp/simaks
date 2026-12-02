{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.partials.admin.head')
</head>
<body>
    <div class="wrapper">
        @include('layouts.partials.admin.sidebar')
        <div class="main-panel">
            @include('layouts.partials.admin.navbar')
            <div class="container">
                <div class="page-inner">
                    @yield('content')
                </div>
            </div>
            @include('layouts.partials.admin.footer')
        </div>
    </div>
    @include('layouts.partials.admin.scripts')
    @stack('scripts')
    @yield('scripts')
</body>
</html>