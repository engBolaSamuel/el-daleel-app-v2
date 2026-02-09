<div class="spectrum-animate-in">
    <!-- Page Header -->
    <div class="spectrum-PageHeader">
        <div>
            <h1 class="spectrum-Heading spectrum-Heading--sizeXXL">{{ __('app.dashboard') }}</h1>
            <p class="spectrum-Body spectrum-Body--secondary mt-1">{{ __('app.welcome_message') }}</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Provinces Stats -->
        <div class="spectrum-StatCard">
            <div class="spectrum-StatCard-icon spectrum-StatCard-icon--accent">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="spectrum-StatCard-value">{{ $provincesCount ?? 0 }}</div>
            <div class="spectrum-StatCard-label">{{ __('geography.provinces') }}</div>
        </div>

        <!-- Areas Stats -->
        <div class="spectrum-StatCard">
            <div class="spectrum-StatCard-icon spectrum-StatCard-icon--positive">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
            </div>
            <div class="spectrum-StatCard-value">{{ $areasCount ?? 0 }}</div>
            <div class="spectrum-StatCard-label">{{ __('geography.areas') }}</div>
        </div>

        <!-- Centers Stats -->
        <div class="spectrum-StatCard">
            <div class="spectrum-StatCard-icon spectrum-StatCard-icon--notice">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div class="spectrum-StatCard-value">{{ $centersCount ?? 0 }}</div>
            <div class="spectrum-StatCard-label">{{ __('geography.centers') }}</div>
        </div>

        <!-- Streets Stats -->
        <div class="spectrum-StatCard">
            <div class="spectrum-StatCard-icon spectrum-StatCard-icon--negative">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
            </div>
            <div class="spectrum-StatCard-value">{{ $streetsCount ?? 0 }}</div>
            <div class="spectrum-StatCard-label">{{ __('geography.streets') }}</div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="spectrum-Card">
        <div class="spectrum-Card-header">
            <h2 class="spectrum-Heading spectrum-Heading--sizeM">{{ __('app.quick_actions') }}</h2>
        </div>
        <div class="spectrum-Card-body">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('admin.geography.provinces') }}" 
                   class="spectrum-Button spectrum-Button--outline spectrum-Button--primary spectrum-Button--sizeL w-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    {{ __('geography.provinces') }}
                </a>
                <a href="{{ route('admin.geography.areas') }}" 
                   class="spectrum-Button spectrum-Button--outline spectrum-Button--primary spectrum-Button--sizeL w-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    {{ __('geography.areas') }}
                </a>
                <a href="{{ route('admin.geography.centers') }}" 
                   class="spectrum-Button spectrum-Button--outline spectrum-Button--primary spectrum-Button--sizeL w-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    {{ __('geography.centers') }}
                </a>
                <a href="{{ route('admin.geography.streets') }}" 
                   class="spectrum-Button spectrum-Button--outline spectrum-Button--primary spectrum-Button--sizeL w-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    {{ __('geography.streets') }}
                </a>
            </div>
        </div>
    </div>
</div>
