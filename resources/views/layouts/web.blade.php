{{-- resources/views/layouts/web.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.partials.web.head')
</head>

<body class="index-page">
    @include('layouts.partials.web.navbar')
    <main class="main">
        @yield('content')
    </main>
    @include('layouts.partials.web.footer')
    @include('layouts.partials.web.scripts')

</body>

</html>