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

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="spectrum-dark font-sans antialiased text-(--spectrum-neutral-content-color-default) bg-(--spectrum-background-layer-1)">
    
    <!-- Navbar -->
    <header class="bg-(--spectrum-background-layer-2) border-b border-(--spectrum-gray-300) sticky top-0 z-50">
        <nav class="container mx-auto px-4 h-16 flex items-center justify-between">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-2">
                <svg class="w-8 h-8 text-(--spectrum-blue-600)" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
                <span class="text-xl font-bold text-(--spectrum-neutral-content-color-default)">{{ __('app.copyright') }}</span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-8">
                <a href="/" class="font-medium transition-colors hover:text-(--spectrum-blue-600) {{ request()->is('/') ? 'text-(--spectrum-blue-600)' : 'text-(--spectrum-neutral-content-color-quiet)' }}">{{ __('app.home') }}</a>
                <a href="{{ route('public.search') }}" class="font-medium transition-colors hover:text-(--spectrum-blue-600) {{ request()->routeIs('public.search') ? 'text-(--spectrum-blue-600)' : 'text-(--spectrum-neutral-content-color-quiet)' }}">{{ __('app.explore') }}</a>
                <a href="{{ route('public.jobs') }}" class="font-medium transition-colors hover:text-(--spectrum-blue-600) {{ request()->routeIs('public.jobs') ? 'text-(--spectrum-blue-600)' : 'text-(--spectrum-neutral-content-color-quiet)' }}">{{ __('app.jobs') }}</a>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-4">
                <!-- Lang Switcher -->
                <div class="flex gap-2 text-sm">
                    <a href="{{ route('language.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'font-bold text-(--spectrum-blue-600)' : 'text-(--spectrum-neutral-content-color-quiet)' }}">EN</a>
                    <span class="text-(--spectrum-gray-300)">|</span>
                    <a href="{{ route('language.switch', 'ar') }}" class="{{ app()->getLocale() == 'ar' ? 'font-bold text-(--spectrum-blue-600)' : 'text-(--spectrum-neutral-content-color-quiet)' }}">AR</a>
                </div>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="spectrum-Button spectrum-Button--fill spectrum-Button--accent spectrum-Button--sizeM">{{ __('app.dashboard') }}</a>
                @else
                    <a href="{{ route('login') }}" class="spectrum-Button spectrum-Button--outline spectrum-Button--primary spectrum-Button--sizeM">{{ __('app.login') }}</a>
                @endauth
            </div>
        </nav>
    </header>

    <!-- Content -->
    <main>
        @if (session()->has('message'))
            <div class="container mx-auto px-4 mt-6">
                <div class="spectrum-Alert spectrum-Alert--success p-4 rounded bg-[rgba(34,197,94,0.1)] text-(--spectrum-green-600) border border-[rgba(34,197,94,0.3)]">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>{{ session('message') }}</span>
                    </div>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-(--spectrum-background-layer-2) border-t border-(--spectrum-gray-300) mt-20 py-12">
        <div class="container mx-auto px-4 text-center text-(--spectrum-neutral-content-color-quiet)">
            <p>&copy; {{ date('Y') }} {{ __('app.copyright') }}. {{ __('app.rights_reserved') }}</p>
        </div>
    </footer>
</body>
</html>
