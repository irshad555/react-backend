<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Dynamic Title --}}
  
    <title>@yield('title', 'Admin') - {{ config('app.name', 'Laravel') }}</title>

    {{-- SEO Meta Tags --}}
    <meta name="description" content="@yield('description', 'Admin Dashboard')">
    <meta name="keywords" content="@yield('keywords', 'admin, dashboard, management')">
    <meta name="author" content="@yield('author', config('app.name'))">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    {{-- Favicon --}}
    <link rel="icon" href="@yield('favicon', asset('favicon.ico'))" type="image/x-icon"> 


    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">

    {{-- Core Styles --}}
    <link href="{{ asset('admin-assets/css/vendor.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet">

    {{-- Global Config --}}
    <script src="{{ asset('admin-assets/js/config.min.js') }}" defer></script>

    {{-- Page Specific Styles --}}
    @stack('styles')
    @yield('styles')
</head>
<body>
    <div class="wrapper">
        {{-- Header --}}
        @include('admin.partials.header')

        {{-- Sidebar --}}
        @include('admin.partials.sidebar')

        {{-- Flash & Error Messages --}}
    

        {{-- Page Content --}}
        <div class="page-content">
            @yield('content')
        </div>

        {{-- Footer --}}
        @include('admin.partials.footer')
    </div>

    {{-- Core Scripts (Defer loading for better performance) --}}
    <script src="{{ asset('admin-assets/js/vendor.js') }}" defer></script>
    <script src="{{ asset('admin-assets/js/app.js') }}" defer></script>

    {{-- Optional Vendor Scripts --}}
    <script src="{{ asset('admin-assets/vendor/jsvectormap/js/jsvectormap.min.js') }}" defer></script>
    <script src="{{ asset('admin-assets/vendor/jsvectormap/maps/world-merc.js') }}" defer></script>
    <script src="{{ asset('admin-assets/vendor/jsvectormap/maps/world.js') }}" defer></script>

    {{-- Page Specific Scripts --}}
    <!-- <script src="{{ asset('admin-assets/js/pages/dashboard.js') }}" defer></script> -->
    <!-- jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    @stack('scripts')
    @yield('scripts')
    @stack('additional_scripts')
</body>
</html>
