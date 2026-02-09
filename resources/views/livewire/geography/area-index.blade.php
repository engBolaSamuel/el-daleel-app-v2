<div class="spectrum-animate-in">
    <!-- Page Header -->
    <div class="spectrum-PageHeader">
        <div>
            <h1 class="spectrum-Heading spectrum-Heading--sizeXL">{{ __('geography.areas') }}</h1>
            <p class="spectrum-Body spectrum-Body--secondary mt-1">{{ __('geography.manage_areas') }}</p>
        </div>
        <button wire:click="openCreateModal" 
                class="spectrum-Button spectrum-Button--fill spectrum-Button--accent spectrum-Button--sizeM">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            {{ __('geography.add_area') }}
        </button>
    </div>

    <!-- Filters -->
    <div class="spectrum-Card mb-4">
        <div class="spectrum-Card-body">
            <div class="flex flex-wrap gap-4 items-end">
                <div class="spectrum-Picker flex-1 min-w-[200px]">
                    <label class="spectrum-FieldLabel">{{ __('geography.province') }} <span class="text-[var(--spectrum-red-600)]">*</span></label>
                    <select wire:model.live="provinceFilter" class="spectrum-Picker-trigger">
                        <option value="">{{ __('geography.select_province_first') }}</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}">{{ $province->name_en }} - {{ $province->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="spectrum-Card">
        @if(!$provinceFilter)
            <!-- No Province Selected Message -->
            <div class="py-16 text-center">
                <svg class="w-16 h-16 mx-auto mb-4 text-[var(--spectrum-gray-500)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
                <h3 class="spectrum-Heading spectrum-Heading--sizeM text-[var(--spectrum-gray-600)]">{{ __('geography.select_province_to_view_areas') }}</h3>
                <p class="spectrum-Body spectrum-Body--secondary mt-2">{{ __('geography.choose_province_from_filter') }}</p>
            </div>
        @else
            <table class="spectrum-Table">
                <thead class="spectrum-Table-head">
                    <tr>
                        <th class="spectrum-Table-headCell">{{ __('geography.id') }}</th>
                        <th class="spectrum-Table-headCell">{{ __('geography.province') }}</th>
                        <th class="spectrum-Table-headCell">{{ __('geography.name_en') }}</th>
                        <th class="spectrum-Table-headCell">{{ __('geography.name_ar') }}</th>
                        <th class="spectrum-Table-headCell">{{ __('geography.centers_count') }}</th>
                        <th class="spectrum-Table-headCell">{{ __('geography.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="spectrum-Table-body">
                    @forelse($areas as $area)
                        <tr class="spectrum-Table-row">
                            <td class="spectrum-Table-cell font-medium">{{ $area->id }}</td>
                            <td class="spectrum-Table-cell">
                                <span class="spectrum-Badge spectrum-Badge--neutral">{{ $area->province->name_en ?? '-' }}</span>
                            </td>
                            <td class="spectrum-Table-cell">{{ $area->name_en }}</td>
                            <td class="spectrum-Table-cell">{{ $area->name_ar }}</td>
                            <td class="spectrum-Table-cell">
                                <span class="spectrum-Badge spectrum-Badge--accent">{{ $area->centers_count }}</span>
                            </td>
                            <td class="spectrum-Table-cell">
                                <div class="flex gap-2">
                                    <button wire:click="edit({{ $area->id }})" 
                                            class="spectrum-ActionButton" title="{{ __('geography.edit') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <button wire:click="delete({{ $area->id }})" 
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
                            <td colspan="6" class="spectrum-Table-cell text-center py-8 text-[var(--spectrum-gray-600)]">
                                {{ __('geography.no_areas') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            <!-- Pagination -->
            @if($areas && $areas->hasPages())
                <div class="p-4 border-t border-[var(--spectrum-gray-300)]">
                    {{ $areas->links() }}
                </div>
            @endif
        @endif
    </div>

    <!-- Create/Edit Modal -->
    @if($showModal)
        <div class="spectrum-Modal-wrapper">
            <div class="spectrum-Underlay" wire:click="$set('showModal', false)"></div>
            <div class="spectrum-Dialog">
                <div class="spectrum-Dialog-heading">
                    <h2>{{ $editingId ? __('geography.edit_area') : __('geography.create_area') }}</h2>
                    <button wire:click="$set('showModal', false)" class="spectrum-ActionButton">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <form wire:submit="save">
                    <div class="spectrum-Dialog-content space-y-4">
                        <div class="spectrum-Picker">
                            <label class="spectrum-FieldLabel">{{ __('geography.province') }}</label>
                            <select wire:model="province_id" class="spectrum-Picker-trigger">
                                <option value="">{{ __('geography.select_province') }}</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}">{{ $province->name_en }} - {{ $province->name_ar }}</option>
                                @endforeach
                            </select>
                            @error('province_id') 
                                <span class="text-[var(--spectrum-red-600)] text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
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
