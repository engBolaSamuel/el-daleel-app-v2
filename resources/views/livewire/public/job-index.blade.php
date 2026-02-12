<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-(--spectrum-neutral-content-color-default) mb-2">{{ __('recruitment.find_your_dream_job') }}</h1>
        <p class="text-(--spectrum-neutral-content-color-quiet) mb-8">{{ __('recruitment.browse_opportunities') }}</p>

        <!-- Search -->
        <div class="bg-(--spectrum-background-layer-2) p-4 rounded-lg shadow-sm border border-(--spectrum-gray-300) mb-8 flex gap-4">
            <div class="flex-1">
                <input type="text" wire:model.live="search" class="w-full h-10 px-4 rounded bg-(--spectrum-background-layer-1) border-gray-600 text-white focus:border-blue-500 focus:ring-blue-500 placeholder-gray-500" placeholder="{{ __('recruitment.search_jobs_placeholder') }}">
            </div>
        </div>

        <!-- Job List -->
        <div class="space-y-4">
            @forelse($jobs as $job)
                <div class="bg-(--spectrum-background-layer-2) p-6 rounded-lg shadow-sm border border-(--spectrum-gray-300) hover:border-(--spectrum-blue-600) transition-colors group">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-xl font-bold text-(--spectrum-neutral-content-color-default) group-hover:text-(--spectrum-blue-600) transition-colors">{{ $job->title }}</h2>
                            <div class="flex items-center gap-2 mt-1 text-sm text-(--spectrum-neutral-content-color-quiet)">
                                <span class="font-medium text-(--spectrum-neutral-content-color-default)">{{ $job->merchant->name }}</span>
                                <span>•</span>
                                <span>{{ $job->merchant->street->center->area->province->{'name_' . app()->getLocale()} ?? __('recruitment.location_na') }}</span>
                                <span>•</span>
                                <span>{{ $job->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <button wire:click="openApplicationModal({{ $job->id }})" class="spectrum-Button spectrum-Button--fill spectrum-Button--accent">{{ __('recruitment.apply') }}</button>
                    </div>
                    <div class="mt-4 text-(--spectrum-neutral-content-color-quiet) text-sm line-clamp-2">
                        {{ $job->description }}
                    </div>
                </div>
            @empty
                <div class="text-center py-12 text-(--spectrum-neutral-content-color-quiet)">
                    <p class="text-lg">{{ __('recruitment.no_jobs') }}</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $jobs->links() }}
        </div>
    </div>

    <!-- Application Modal -->
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-black bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="closeApplicationModal"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-(--spectrum-background-layer-2) rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-(--spectrum-gray-300)">
                    <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-(--spectrum-neutral-content-color-default)" id="modal-title">
                                    {{ __('recruitment.apply_for_job') }}
                                </h3>
                                <div class="mt-4">
                                    <form wire:submit.prevent="apply">
                                        <div class="mb-4">
                                            <label class="block text-(--spectrum-neutral-content-color-quiet) text-sm font-bold mb-2" for="cv">
                                                {{ __('recruitment.upload_cv') }}
                                            </label>
                                            <input type="file" wire:model="cv" id="cv" class="shadow appearance-none border border-gray-600 rounded w-full py-2 px-3 text-white bg-(--spectrum-background-layer-1) leading-tight focus:outline-none focus:shadow-outline">
                                            @error('cv') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                                        </div>
                                        
                                        <div class="flex justify-end gap-2 mt-6">
                                            <button type="button" wire:click="closeApplicationModal" class="spectrum-Button spectrum-Button--outline spectrum-Button--secondary">
                                                {{ __('recruitment.cancel') }}
                                            </button>
                                            <button type="submit" class="spectrum-Button spectrum-Button--fill spectrum-Button--accent" wire:loading.attr="disabled">
                                                {{ __('recruitment.submit_application') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
