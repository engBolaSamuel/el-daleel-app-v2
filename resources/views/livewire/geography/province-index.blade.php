<div class="spectrum-animate-in">
    <!-- Page Header -->
    <div class="spectrum-PageHeader">
        <div>
            <h1 class="spectrum-Heading spectrum-Heading--sizeXL">{{ __('geography.provinces') }}</h1>
            <p class="spectrum-Body spectrum-Body--secondary mt-1">{{ __('geography.manage_provinces') }}</p>
        </div>
        <button wire:click="openCreateModal" 
                class="spectrum-Button spectrum-Button--fill spectrum-Button--accent spectrum-Button--sizeM">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            {{ __('geography.add_province') }}
        </button>
    </div>

    <!-- Table Card -->
    <div class="spectrum-Card">
        <table class="spectrum-Table">
            <thead class="spectrum-Table-head">
                <tr>
                    <th class="spectrum-Table-headCell">{{ __('geography.id') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('geography.name_en') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('geography.name_ar') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('geography.areas_count') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('geography.actions') }}</th>
                </tr>
            </thead>
            <tbody class="spectrum-Table-body">
                @forelse($provinces as $province)
                    <tr class="spectrum-Table-row">
                        <td class="spectrum-Table-cell font-medium">{{ $province->id }}</td>
                        <td class="spectrum-Table-cell">{{ $province->name_en }}</td>
                        <td class="spectrum-Table-cell">{{ $province->name_ar }}</td>
                        <td class="spectrum-Table-cell">
                            <span class="spectrum-Badge spectrum-Badge--accent">{{ $province->areas->count() }}</span>
                        </td>
                        <td class="spectrum-Table-cell">
                            <div class="flex gap-2">
                                <button wire:click="edit({{ $province->id }})" 
                                        class="spectrum-ActionButton" title="{{ __('geography.edit') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button wire:click="delete({{ $province->id }})" 
                                        wire:confirm="{{ __('geography.confirm_delete') }}"
                                        class="spectrum-ActionButton text-[var(--spectrum-red-600)]" title="{{ __('geography.delete') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="spectrum-Table-row">
                        <td colspan="5" class="spectrum-Table-cell text-center py-8 text-[var(--spectrum-gray-600)]">
                            {{ __('geography.no_provinces') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $provinces->links() }}
    </div>

    <!-- Create/Edit Modal -->
    @if($showModal)
        <div class="spectrum-Modal-wrapper">
            <div class="spectrum-Underlay" wire:click="$set('showModal', false)"></div>
            <div class="spectrum-Dialog">
                <div class="spectrum-Dialog-heading">
                    <h2>{{ $editingId ? __('geography.edit_province') : __('geography.create_province') }}</h2>
                    <button wire:click="$set('showModal', false)" class="spectrum-ActionButton">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <form wire:submit="save">
                    <div class="spectrum-Dialog-content space-y-4">
                        <div class="spectrum-Textfield">
                            <label class="spectrum-FieldLabel">{{ __('geography.name_en') }}</label>
                            <input type="text" wire:model="name_en" 
                                   class="spectrum-Textfield-input" 
                                   placeholder="{{ __('geography.enter_name_en') }}">
                            @error('name_en') 
                                <span class="text-[var(--spectrum-red-600)] text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="spectrum-Textfield">
                            <label class="spectrum-FieldLabel">{{ __('geography.name_ar') }}</label>
                            <input type="text" wire:model="name_ar" 
                                   class="spectrum-Textfield-input" 
                                   placeholder="{{ __('geography.enter_name_ar') }}">
                            @error('name_ar') 
                                <span class="text-[var(--spectrum-red-600)] text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="spectrum-Dialog-footer">
                        <button type="button" wire:click="$set('showModal', false)" 
                                class="spectrum-Button spectrum-Button--outline spectrum-Button--secondary spectrum-Button--sizeM">
                            {{ __('geography.cancel') }}
                        </button>
                        <button type="submit" 
                                class="spectrum-Button spectrum-Button--fill spectrum-Button--accent spectrum-Button--sizeM">
                            {{ __('geography.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
