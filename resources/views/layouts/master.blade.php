<!doctype html>
<html lang="zxx" class="theme-light">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- Header Links -->
    @include('layouts.parts.header-links')
    {{-- @include('layouts.parts.css') --}}
    @stack('css')
</head>

<body>
    <!-- Preloader -->
    @include('layouts.preloader')

    <!-- Header -->
    @include('layouts.header')

    <!-- main-area -->
    @yield('content')
    <!-- main-area-end -->

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Footer Links -->
    @include('layouts.parts.footer-links')

    @stack('script')
    
</body>

</html>