<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'El Daleel') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Spectrum CSS -->
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/vars/spectrum-global.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/vars/spectrum-medium.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/vars/spectrum-light.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/components/page/index.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/components/typography/index.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/components/button/index.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/components/textfield/index.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/components/picker/index.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/components/card/index.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/components/badge/index.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/components/actionbutton/index.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/components/table/index.css">
    <link rel="stylesheet" href="https://opensource.adobe.com/spectrum-css-dist/components/icon/index.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="spectrum spectrum--medium spectrum--light text-gray-900 antialiased font-sans">
    
    <!-- Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-4 h-16 flex items-center justify-between">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-2">
                <span class="text-2xl font-bold text-blue-600">El Daleel</span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-8">
                <a href="/" class="text-gray-600 hover:text-blue-600 font-medium {{ request()->is('/') ? 'text-blue-600' : '' }}">Home</a>
                <a href="{{ route('public.search') }}" class="text-gray-600 hover:text-blue-600 font-medium {{ request()->routeIs('public.search') ? 'text-blue-600' : '' }}">Explore</a>
                <a href="{{ route('public.jobs') }}" class="text-gray-600 hover:text-blue-600 font-medium {{ request()->routeIs('public.jobs') ? 'text-blue-600' : '' }}">Jobs</a>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-4">
                <!-- Lang Switcher -->
                <div class="flex gap-2 text-sm">
                    <a href="{{ route('language.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'font-bold text-blue-600' : 'text-gray-500' }}">EN</a>
                    <span class="text-gray-300">|</span>
                    <a href="{{ route('language.switch', 'ar') }}" class="{{ app()->getLocale() == 'ar' ? 'font-bold text-blue-600' : 'text-gray-500' }}">AR</a>
                </div>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="spectrum-Button spectrum-Button--primary spectrum-Button--sizeM">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="spectrum-Button spectrum-Button--secondary spectrum-Button--outline spectrum-Button--sizeM">Log In</a>
                @endauth
            </div>
        </nav>
    </header>

    <!-- Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-gray-100 mt-20 py-12 border-t">
        <div class="container mx-auto px-4 text-center text-gray-500">
            <p>&copy; {{ date('Y') }} El Daleel. All rights reserved.</p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
