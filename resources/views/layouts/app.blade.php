<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="MovieHub - Premium movie booking platform with the best cinema experience">
    <meta name="keywords" content="movies, cinema, booking, tickets, entertainment">
    <meta name="author" content="MovieHub">

    <title>{{ config('app.name', 'MovieHub') }} - @yield('title', 'Premium Movie Booking Platform')</title>

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="dns-prefetch" href="https://fonts.bunny.net">
    
    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    <!-- Scripts -->
    <link rel="stylesheet" href="{{ asset('build/assets/app-BqaqF1K1.css') }}?v={{ time() }}">
    <script src="{{ asset('build/assets/app-CXDpL9bK.js') }}?v={{ time() }}" defer></script>
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-white text-gray-900">
    <div class="min-h-screen flex flex-col">
        @include('layouts.header')
        
        <main class="flex-1">
            @yield('content')
        </main>
        
        @include('layouts.footer')
    </div>
    
    <!-- Performance optimization script -->
    <script>
        // Add scroll behavior for smooth navigation
        document.addEventListener('DOMContentLoaded', function() {
            // Add scrolled class to navigation on scroll
            const nav = document.querySelector('.nav-professional');
            if (nav) {
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 50) {
                        nav.classList.add('scrolled');
                    } else {
                        nav.classList.remove('scrolled');
                    }
                });
            }
            
            // Close mobile menu when clicking on links
            const mobileLinks = document.querySelectorAll('.mobile-nav a');
            mobileLinks.forEach(link => {
                link.addEventListener('click', () => {
                    const mobileMenu = Alpine.store && Alpine.store('mobileMenuOpen');
                    if (mobileMenu) {
                        mobileMenu = false;
                    }
                });
            });
        });
    </script>
</body>
</html>
