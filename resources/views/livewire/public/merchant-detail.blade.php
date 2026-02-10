<div class="bg-gray-50 min-h-screen pb-12">
    <!-- Cover & Info -->
    <div class="bg-white shadow-sm border-b">
        <div class="h-48 md:h-64 bg-linear-to-r from-blue-600 to-indigo-700 relative">
            <div class="absolute inset-0 bg-black/20"></div>
        </div>
        
        <div class="container mx-auto px-4 relative -mt-16 pb-8">
            <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col md:flex-row gap-6 items-start">
                <div class="w-24 h-24 md:w-32 md:h-32 bg-gray-200 rounded-lg shrink-0 flex items-center justify-center text-gray-400 border-4 border-white shadow-sm">
                    <span class="text-4xl">logo</span>
                </div>
                
                <div class="flex-1 space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold uppercase rounded">
                            {{ $merchant->subCategory->category->{'name_' . app()->getLocale()} }}
                        </span>
                        <span class="text-gray-500 text-sm">• {{ $merchant->subCategory->{'name_' . app()->getLocale()} }}</span>
                    </div>
                    
                    <h1 class="text-3xl font-bold text-gray-900">{{ $merchant->name }}</h1>
                    
                    <div class="flex items-center text-gray-600 gap-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $merchant->street->name ?? '' }}, {{ $merchant->street->center->name ?? '' }}, {{ $merchant->street->center->area->province->{'name_' . app()->getLocale()} ?? '' }}
                    </div>
                </div>

                <div class="flex gap-3">
                    <button class="spectrum-Button spectrum-Button--primary">Contact</button>
                    <button class="spectrum-Button spectrum-Button--secondary spectrum-Button--outline">Share</button>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 mt-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Products & Services -->
            <div class="lg:col-span-2 space-y-8">
                <!-- About -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-bold mb-4 border-b pb-2">About Us</h2>
                    <p class="text-gray-600 leading-relaxed">{{ $merchant->description ?? 'No description provided.' }}</p>
                </div>

                <!-- Products -->
                <div>
                    <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                        <span>Products & Services</span>
                        <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">{{ $merchant->products->count() }}</span>
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($merchant->products as $product)
                            <div class="bg-white rounded-lg shadow-sm border p-4 flex gap-4 hover:shadow-md transition-shadow">
                                <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center shrink-0 text-gray-300">
                                    img
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">{{ $product->{'name_' . app()->getLocale()} }}</h3>
                                    <p class="text-blue-600 font-bold mt-1">${{ number_format($product->price, 2) }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 col-span-2">No products listed.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Jobs -->
                @if($merchant->jobs->count() > 0)
                    <div>
                        <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                            <span>Career Opportunities</span>
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ $merchant->jobs->count() }}</span>
                        </h2>
                        
                        <div class="space-y-4">
                            @foreach($merchant->jobs as $job)
                                <div class="bg-white rounded-lg shadow-sm border p-6 hover:border-blue-300 transition-colors">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h3 class="font-bold text-lg text-gray-900">{{ $job->title }}</h3>
                                            <p class="text-gray-500 text-sm mt-1">Posted {{ $job->created_at->diffForHumans() }}</p>
                                        </div>
                                        <button class="text-blue-600 font-medium text-sm hover:underline">Apply Now</button>
                                    </div>
                                    <p class="text-gray-600 mt-3 text-sm line-clamp-2">{{ $job->description }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Info Sidebar -->
            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Contact Information</h3>
                    <ul class="space-y-3 text-sm text-gray-600">
                        @if($merchant->phone)
                            <li class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">ph</span>
                                {{ $merchant->phone }}
                            </li>
                        @endif
                        @if($merchant->email)
                            <li class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">@</span>
                                {{ $merchant->email }}
                            </li>
                        @endif
                        <li class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">loc</span>
                            {{ $merchant->street->name }}, {{ $merchant->street->center->name }}
                        </li>
                    </ul>
                </div>

                <div class="bg-gray-100 rounded-lg p-6 text-center">
                    <p class="text-gray-500 text-sm">Opening Hours not available</p>
                </div>
            </div>
        </div>
    </div>
</div>
