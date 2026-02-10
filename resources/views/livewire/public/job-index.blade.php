<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Find Your Dream Job</h1>
        <p class="text-gray-600 mb-8">Browse the latest opportunities from top local merchants.</p>

        <!-- Search -->
        <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-8 flex gap-4">
            <div class="flex-1">
                <input type="text" wire:model.live="search" class="w-full h-10 px-4 rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Search by Job Title or Company...">
            </div>
        </div>

        <!-- Job List -->
        <div class="space-y-4">
            @forelse($jobs as $job)
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-blue-400 transition-colors group">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $job->title }}</h2>
                            <div class="flex items-center gap-2 mt-1 text-sm text-gray-600">
                                <span class="font-medium text-gray-900">{{ $job->merchant->name }}</span>
                                <span>•</span>
                                <span>{{ $job->merchant->street->center->area->province->{'name_' . app()->getLocale()} ?? 'Location N/A' }}</span>
                                <span>•</span>
                                <span>{{ $job->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <button wire:click="openApplicationModal({{ $job->id }})" class="spectrum-Button spectrum-Button--cta">Apply</button>
                    </div>
                    <div class="mt-4 text-gray-600 text-sm line-clamp-2">
                        {{ $job->description }}
                    </div>
                </div>
            @empty
                <div class="text-center py-12 text-gray-500">
                    <p class="text-lg">No active job listings found.</p>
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
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="closeApplicationModal"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Apply for Job
                                </h3>
                                <div class="mt-4">
                                    <form wire:submit.prevent="apply">
                                        <div class="mb-4">
                                            <label class="block text-gray-700 text-sm font-bold mb-2" for="cv">
                                                Upload CV (PDF, DOC)
                                            </label>
                                            <input type="file" wire:model="cv" id="cv" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            @error('cv') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                                        </div>
                                        
                                        <div class="flex justify-end gap-2 mt-6">
                                            <button type="button" wire:click="closeApplicationModal" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                                Cancel
                                            </button>
                                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" wire:loading.attr="disabled">
                                                Submit Application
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
