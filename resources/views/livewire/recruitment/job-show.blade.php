<div class="spectrum-animate-in space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="spectrum-Heading spectrum-Heading--sizeXL">{{ __('recruitment.job_details') }} #{{ $job->id }}</h1>
            <p class="spectrum-Body spectrum-Body--secondary">{{ $job->created_at->format('M d, Y H:i A') }}</p>
        </div>
        <div class="flex gap-2">
            <button wire:click="toggleStatus" 
                    class="spectrum-Button spectrum-Button--outline {{ $job->is_active ? 'spectrum-Button--negative' : 'spectrum-Button--positive' }}">
                {{ $job->is_active ? 'Deactivate' : 'Activate' }}
            </button>
            <a href="{{ route('admin.recruitment.jobs.index') }}" class="spectrum-Button spectrum-Button--outline spectrum-Button--secondary">
                {{ __('recruitment.back_to_list') }}
            </a>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Job Info -->
        <div class="spectrum-Card col-span-2 space-y-6">
            <h2 class="spectrum-Heading spectrum-Heading--sizeM border-b pb-2">{{ $job->title }}</h2>
            <div class="prose max-w-none text-(--spectrum-gray-800)">
                <p>{{ $job->description }}</p>
            </div>
            
            <div class="mt-6 pt-6 border-t">
                <h3 class="spectrum-Heading spectrum-Heading--sizeS mb-2">{{ __('recruitment.applications') }} ({{ $job->applications->count() }})</h3>
                <div class="space-y-4">
                    @forelse($job->applications as $application)
                        <div class="bg-gray-50 p-4 rounded-lg flex justify-between items-center">
                            <div>
                                <div class="font-medium">{{ $application->user->name ?? 'Unknown User' }}</div>
                                <div class="text-sm text-(--spectrum-gray-500)">{{ $application->created_at->format('M d, Y') }}</div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="spectrum-Badge spectrum-Badge--neutral">{{ ucfirst($application->status) }}</span>
                                @if($application->cv_path)
                                    <a href="#" class="text-blue-600 hover:underline text-sm">{{ __('recruitment.cv') }}</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-(--spectrum-gray-500)">{{ __('recruitment.no_applications') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Merchant Info -->
        <div class="space-y-6">
            <div class="spectrum-Card">
                <h2 class="spectrum-Heading spectrum-Heading--sizeM border-b pb-2 mb-4">{{ __('recruitment.merchant') }}</h2>
                <div class="space-y-2">
                    <p><strong>Name:</strong> {{ $job->merchant->name ?? '-' }}</p>
                    <p><strong>Commission:</strong> {{ $job->merchant->commission_rate }}%</p>
                </div>
            </div>

            <div class="spectrum-Card">
                <h2 class="spectrum-Heading spectrum-Heading--sizeM border-b pb-2 mb-4">{{ __('recruitment.status') }}</h2>
                <span class="spectrum-Badge {{ $job->is_active ? 'spectrum-Badge--positive' : 'spectrum-Badge--neutral' }} spectrum-Badge--sizeL w-full justify-center">
                    {{ $job->is_active ? __('recruitment.active') : __('recruitment.inactive') }}
                </span>
            </div>
        </div>
    </div>
</div>
