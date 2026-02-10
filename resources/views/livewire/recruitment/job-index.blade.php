<div class="spectrum-animate-in">
    <!-- Page Header -->
    <div class="spectrum-PageHeader">
        <div>
            <h1 class="spectrum-Heading spectrum-Heading--sizeXL">{{ __('recruitment.jobs') }}</h1>
            <p class="spectrum-Body spectrum-Body--secondary mt-1">{{ __('recruitment.manage_jobs') }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex gap-4 mb-4">
        <div class="spectrum-Textfield w-64">
            <input type="text" wire:model.live="search" class="spectrum-Textfield-input" placeholder="Search Job Title or Merchant...">
        </div>
    </div>

    <!-- Table Card -->
    <div class="spectrum-Card">
        <table class="spectrum-Table">
            <thead class="spectrum-Table-head">
                <tr>
                    <th class="spectrum-Table-headCell">{{ __('recruitment.id') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('recruitment.title') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('recruitment.merchant') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('recruitment.applications') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('recruitment.status') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('recruitment.created_at') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('recruitment.actions') }}</th>
                </tr>
            </thead>
            <tbody class="spectrum-Table-body">
                @forelse($jobs as $job)
                    <tr class="spectrum-Table-row">
                        <td class="spectrum-Table-cell font-medium">#{{ $job->id }}</td>
                        <td class="spectrum-Table-cell font-bold">{{ $job->title }}</td>
                        <td class="spectrum-Table-cell">{{ $job->merchant->name ?? '-' }}</td>
                        <td class="spectrum-Table-cell">
                            <span class="spectrum-Badge spectrum-Badge--accent">{{ $job->applications_count }}</span>
                        </td>
                        <td class="spectrum-Table-cell">
                            <span class="spectrum-Badge 
                                @if($job->is_active) spectrum-Badge--positive 
                                @else spectrum-Badge--neutral @endif">
                                {{ $job->is_active ? __('recruitment.active') : __('recruitment.inactive') }}
                            </span>
                        </td>
                        <td class="spectrum-Table-cell text-sm text-(--spectrum-gray-500)">{{ $job->created_at->format('M d, Y') }}</td>
                        <td class="spectrum-Table-cell">
                            <a href="{{ route('admin.recruitment.jobs.show', $job->id) }}" 
                               class="spectrum-Button spectrum-Button--outline spectrum-Button--secondary spectrum-Button--sizeS">
                                {{ __('recruitment.view') }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr class="spectrum-Table-row">
                        <td colspan="7" class="spectrum-Table-cell text-center py-8 text-(--spectrum-gray-600)">
                            {{ __('recruitment.no_jobs') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $jobs->links() }}
    </div>
</div>
