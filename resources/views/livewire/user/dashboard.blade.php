<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar -->
        <div class="w-full md:w-1/4">
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-xl">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-900">{{ auth()->user()->name }}</h2>
                        <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                
                <nav class="space-y-2">
                    <a href="{{ route('user.dashboard') }}" class="block px-4 py-2 bg-blue-50 text-blue-700 font-medium rounded">My Applications</a>
                    <!-- Add more links here later like Profile Settings -->
                </nav>

                <div class="mt-8 pt-8 border-t">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 rounded">Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="w-full md:w-3/4">
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-6">My Job Applications</h1>

                <div class="space-y-4">
                    @forelse($applications as $application)
                        <div class="border rounded-lg p-4 hover:border-blue-300 transition-colors">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-bold text-lg">{{ $application->job->title }}</h3>
                                    <p class="text-gray-600">{{ $application->job->merchant->name }}</p>
                                    <p class="text-sm text-gray-400 mt-1">Applied {{ $application->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-sm font-medium
                                    @if($application->status === 'hired') bg-green-100 text-green-800
                                    @elseif($application->status === 'viewed') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-gray-500">
                            <p>You haven't applied to any jobs yet.</p>
                            <a href="{{ route('public.jobs') }}" class="text-blue-600 hover:underline mt-2 inline-block">Browse Jobs</a>
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $applications->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
