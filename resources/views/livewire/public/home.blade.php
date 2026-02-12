<div>
    <!-- Hero Section -->
    <section class="bg-linear-to-r from-blue-600 to-indigo-700 text-white py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <h1 class="text-5xl font-bold mb-6 font-display">{{ __('app.discover_best_local_businesses') }}</h1>
            <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto">{{ __('app.find_top_rated_merchants') }}</p>
            
            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-xl p-2 flex gap-2">
                <div class="flex-1 relative">
                    <input type="text" wire:model="searchQuery" wire:keydown.enter="search" 
                        class="w-full h-12 px-4 rounded-md text-gray-800 placeholder-gray-400 focus:outline-none"
                        placeholder="{{ __('app.search_placeholder') }}">
                </div>
                <button wire:click="search" class="bg-blue-600 hover:bg-blue-700 text-white px-8 h-12 rounded-md font-medium transition-colors duration-200">
                    {{ __('app.search') }}
                </button>
            </div>
        </div>
    </section>

    <!-- Featured Categories -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">{{ __('app.popular_categories') }}</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                @foreach($featuredCategories as $category)
                    <a href="{{ route('public.search', ['category' => $category->id]) }}" 
                       class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-6 text-center group border border-gray-100">
                        <div class="w-12 h-12 mx-auto bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <!-- Icon Placeholder -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </div>
                        <h3 class="font-medium text-gray-900 mb-1">{{ $category->{'name_' . app()->getLocale()} }}</h3>
                        <p class="text-xs text-gray-500">{{ $category->merchants_count }} {{ __('app.merchants_count') }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Latest Merchants -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">{{ __('app.new_on_el_daleel') }}</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($latestMerchants as $merchant)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="h-48 bg-gray-200 relative">
                            <!-- Cover Image Placeholder -->
                            <div class="absolute inset-0 flex items-center justify-center text-gray-400">
                                <span class="text-4xl">store</span>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">
                                        {{ $merchant->mainCategory->{'name_' . app()->getLocale()} ?? 'General' }}
                                    </span>
                                    <h3 class="text-xl font-bold text-gray-900 mt-1 truncate">{{ $merchant->name }}</h3>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                                {{ Str::limit($merchant->description ?? __('app.no_description'), 80) }}
                            </p>
                            <a href="{{ route('public.merchant.show', $merchant->slug ?? $merchant->id) }}" 
                               class="block w-full text-center py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors font-medium">
                                {{ __('app.view_profile') }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
