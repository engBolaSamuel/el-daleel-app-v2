<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar Filters -->
        <div class="w-full md:w-1/4">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h3 class="font-bold text-lg mb-4">Filters</h3>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" wire:model.live="q" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Keywords...">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select wire:model.live="category_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->{'name_' . app()->getLocale()} }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                    <select wire:model.live="province_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">All Provinces</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}">{{ $province->{'name_' . app()->getLocale()} }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Results -->
        <div class="w-full md:w-3/4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($merchants as $merchant)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="h-40 bg-gray-200 relative">
                             <!-- Placeholder for cover image -->
                             <div class="absolute inset-0 flex items-center justify-center text-gray-400">
                                <span class="text-3xl">store</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">
                                {{ $merchant->subCategory->category->{'name_' . app()->getLocale()} ?? 'General' }}
                            </span>
                            <h3 class="text-lg font-bold text-gray-900 mt-1 truncate">{{ $merchant->name }}</h3>
                            <p class="text-sm text-gray-500 mb-3 truncate">{{ $merchant->street->center->area->province->{'name_' . app()->getLocale()} ?? '' }}</p>
                            
                            <a href="{{ route('public.merchant.show', $merchant->id) }}" class="block w-full text-center py-2 bg-gray-50 hover:bg-blue-600 hover:text-white rounded transition-colors text-sm font-medium">
                                View Details
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-gray-500">
                        <p class="text-lg">No merchants found matching your criteria.</p>
                        <button wire:click="$set('q', '')" class="text-blue-600 hover:underline mt-2">Clear Search</button>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-8">
                {{ $merchants->links() }}
            </div>
        </div>
    </div>
</div>
