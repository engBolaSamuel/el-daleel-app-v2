<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('app.admin_panel') }} - El Dalil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="spectrum-dark">
    <div class="spectrum-Shell">
        <!-- Sidebar -->
        <aside class="spectrum-Rail">
            <div class="spectrum-Rail-header">
                <svg class="w-8 h-8 text-(--spectrum-blue-600)" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
                <span class="spectrum-Rail-logo">El Dalil</span>
            </div>
            
            <nav class="spectrum-SideNav">
                <div class="spectrum-SideNav-item">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="spectrum-SideNav-itemLink {{ request()->routeIs('admin.dashboard') ? 'is-selected' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        {{ __('app.dashboard') }}
                    </a>
                </div>

                <!-- Geography Section -->
                <div class="mt-6 mb-2 px-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-(--spectrum-gray-600)">
                        {{ __('geography.geography') }}
                    </span>
                </div>

                <div class="spectrum-SideNav-item">
                    <a href="{{ route('admin.geography.provinces') }}" 
                       class="spectrum-SideNav-itemLink {{ request()->routeIs('admin.geography.provinces') ? 'is-selected' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ __('geography.provinces') }}
                    </a>
                </div>

                <div class="spectrum-SideNav-item">
                    <a href="{{ route('admin.geography.areas') }}" 
                       class="spectrum-SideNav-itemLink {{ request()->routeIs('admin.geography.areas') ? 'is-selected' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                        {{ __('geography.areas') }}
                    </a>
                </div>

                <div class="spectrum-SideNav-item">
                    <a href="{{ route('admin.geography.centers') }}" 
                       class="spectrum-SideNav-itemLink {{ request()->routeIs('admin.geography.centers') ? 'is-selected' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        {{ __('geography.centers') }}
                    </a>
                </div>

                <div class="spectrum-SideNav-item">
                    <a href="{{ route('admin.geography.streets') }}" 
                       class="spectrum-SideNav-itemLink {{ request()->routeIs('admin.geography.streets') ? 'is-selected' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                        {{ __('geography.streets') }}
                    </a>
                </div>

                <!-- Catalog Section -->
                <div class="mt-6 mb-2 px-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-(--spectrum-gray-600)">
                        {{ __('catalog.catalog') }}
                    </span>
                </div>

                <div class="spectrum-SideNav-item">
                    <a href="{{ route('admin.catalog.categories') }}" 
                       class="spectrum-SideNav-itemLink {{ request()->routeIs('admin.catalog.categories') ? 'is-selected' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                        {{ __('catalog.categories') }}
                    </a>
                </div>

                <div class="spectrum-SideNav-item">
                    <a href="{{ route('admin.catalog.sub-categories') }}" 
                       class="spectrum-SideNav-itemLink {{ request()->routeIs('admin.catalog.sub-categories') ? 'is-selected' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        {{ __('catalog.sub_categories') }}
                    </a>
                </div>

                <div class="spectrum-SideNav-item">
                    <a href="{{ route('admin.catalog.merchants') }}" 
                       class="spectrum-SideNav-itemLink {{ request()->routeIs('admin.catalog.merchants') ? 'is-selected' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        {{ __('catalog.merchants') }}
                    </a>
                </div>

                <!-- Sales Section -->
                <div class="mt-6 mb-2 px-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-(--spectrum-gray-600)">
                        {{ __('sales.sales') }}
                    </span>
                </div>

                <div class="spectrum-SideNav-item">
                    <a href="{{ route('admin.sales.orders.index') }}" 
                       class="spectrum-SideNav-itemLink {{ request()->routeIs('admin.sales.orders.*') ? 'is-selected' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        {{ __('sales.orders') }}
                    </a>
                </div>

                <!-- Recruitment Section -->
                <div class="mt-6 mb-2 px-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-(--spectrum-gray-600)">
                        {{ __('recruitment.recruitment') }}
                    </span>
                </div>

                <div class="spectrum-SideNav-item">
                    <a href="{{ route('admin.recruitment.jobs.index') }}" 
                       class="spectrum-SideNav-itemLink {{ request()->routeIs('admin.recruitment.jobs.*') ? 'is-selected' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        {{ __('recruitment.jobs') }}
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="spectrum-Main">
            <!-- Top Bar -->
            <header class="spectrum-TopBar">
                <div class="flex items-center gap-4">
                    <h1 class="spectrum-Heading spectrum-Heading--sizeS">{{ __('app.admin_panel') }}</h1>
                </div>
                
                <div class="flex items-center gap-4">
                    <!-- Language Switcher -->
                    <div class="spectrum-LangSwitcher">
                        <a href="{{ route('language.switch', 'ar') }}" 
                           class="spectrum-LangSwitcher-btn {{ app()->getLocale() == 'ar' ? 'is-selected' : '' }}">
                            عربي
                        </a>
                        <a href="{{ route('language.switch', 'en') }}" 
                           class="spectrum-LangSwitcher-btn {{ app()->getLocale() == 'en' ? 'is-selected' : '' }}">
                            EN
                        </a>
                    </div>
                    
                    <!-- User Menu -->
                    <div class="spectrum-UserMenu">
                        <div class="spectrum-Avatar spectrum-Avatar--size300">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="spectrum-UserMenu-name">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="spectrum-UserMenu-logout">
                                {{ __('auth.logout') }}
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="spectrum-Content">
                @if (session()->has('message'))
                    <div class="spectrum-Alert spectrum-Alert--success mb-4 p-4 rounded bg-[rgba(34,197,94,0.1)] text-(--spectrum-green-900) border border-[rgba(34,197,94,0.5)]">
                        <svg class="w-5 h-5 inline-block mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ session('message') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
