<div class="spectrum-animate-in">
    <!-- Page Header -->
    <div class="spectrum-PageHeader">
        <div>
            <h1 class="spectrum-Heading spectrum-Heading--sizeXL">{{ __('catalog.merchants') }}</h1>
            <p class="spectrum-Body spectrum-Body--secondary mt-1">{{ __('catalog.manage_merchants') }}</p>
        </div>
        <button wire:click="openCreateModal" 
                class="spectrum-Button spectrum-Button--fill spectrum-Button--accent spectrum-Button--sizeM">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            {{ __('catalog.add_merchant') }}
        </button>
    </div>

    <!-- Table Card -->
    <div class="spectrum-Card">
        <table class="spectrum-Table">
            <thead class="spectrum-Table-head">
                <tr>
                    <th class="spectrum-Table-headCell">{{ __('catalog.id') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('catalog.name_en') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('catalog.user') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('catalog.category') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('catalog.street') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('catalog.commission_rate') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('catalog.actions') }}</th>
                </tr>
            </thead>
            <tbody class="spectrum-Table-body">
                @forelse($merchants as $merchant)
                    <tr class="spectrum-Table-row">
                        <td class="spectrum-Table-cell font-medium">{{ $merchant->id }}</td>
                        <td class="spectrum-Table-cell">{{ $merchant->name }}</td>
                        <td class="spectrum-Table-cell">{{ $merchant->user->name ?? '-' }}</td>
                        <td class="spectrum-Table-cell">{{ $merchant->subCategory->name_en ?? '-' }}</td>
                        <td class="spectrum-Table-cell">{{ $merchant->street->name_en ?? '-' }}</td>
                        <td class="spectrum-Table-cell">{{ $merchant->commission_rate }}%</td>
                        <td class="spectrum-Table-cell">
                            <div class="flex gap-2">
                                <button wire:click="edit({{ $merchant->id }})" 
                                        class="spectrum-ActionButton" title="{{ __('catalog.edit') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button wire:click="delete({{ $merchant->id }})" 
                                        wire:confirm="{{ __('catalog.confirm_delete') }}"
                                        class="spectrum-ActionButton text-(--spectrum-red-600)" title="{{ __('catalog.delete') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="spectrum-Table-row">
                        <td colspan="7" class="spectrum-Table-cell text-center py-8 text-(--spectrum-gray-600)">
                            {{ __('catalog.no_items') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $merchants->links() }}
    </div>

    <!-- Create/Edit Modal -->
    @if($showModal)
        <div class="spectrum-Modal-wrapper">
            <div class="spectrum-Underlay" wire:click="$set('showModal', false)"></div>
            <div class="spectrum-Dialog">
                <div class="spectrum-Dialog-heading">
                    <h2>{{ $editingId ? __('catalog.edit_merchant') : __('catalog.create_merchant') }}</h2>
                    <button wire:click="$set('showModal', false)" class="spectrum-ActionButton">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <form wire:submit.prevent="save">
                    <div class="spectrum-Dialog-content space-y-4">
                        <div class="spectrum-Textfield">
                            <label class="spectrum-FieldLabel">{{ __('catalog.name_en') }}</label>
                            <input type="text" wire:model="name" 
                                   class="spectrum-Textfield-input" 
                                   placeholder="{{ __('catalog.enter_name_en') }}">
                            @error('name') 
                                <span class="text-(--spectrum-red-600) text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="spectrum-Textfield">
                            <label class="spectrum-FieldLabel">{{ __('catalog.select_user') }}</label>
                            <select wire:model="user_id" class="spectrum-Picker">
                                <option value="">{{ __('catalog.select_user') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('user_id') 
                                <span class="text-(--spectrum-red-600) text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="spectrum-Textfield">
                            <label class="spectrum-FieldLabel">{{ __('catalog.category') }}</label>
                            <select wire:model="sub_category_id" class="spectrum-Picker">
                                <option value="">{{ __('catalog.select_category') }}</option>
                                @foreach($subCategories as $subCat)
                                    <option value="{{ $subCat->id }}">{{ $subCat->name_en }} ({{ $subCat->category->name_en }})</option>
                                @endforeach
                            </select>
                            @error('sub_category_id') 
                                <span class="text-(--spectrum-red-600) text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="spectrum-Textfield">
                            <label class="spectrum-FieldLabel">{{ __('catalog.select_street') }}</label>
                            <select wire:model="street_id" class="spectrum-Picker">
                                <option value="">{{ __('catalog.select_street') }}</option>
                                @foreach($streets as $street)
                                    <option value="{{ $street->id }}">{{ $street->name_en }}</option>
                                @endforeach
                            </select>
                            @error('street_id') 
                                <span class="text-(--spectrum-red-600) text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="spectrum-Textfield">
                            <label class="spectrum-FieldLabel">{{ __('catalog.commission_rate') }} (%)</label>
                            <input type="number" wire:model="commission_rate" step="0.01" 
                                   class="spectrum-Textfield-input" 
                                   placeholder="0.00">
                            @error('commission_rate') 
                                <span class="text-(--spectrum-red-600) text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="spectrum-Dialog-footer">
                        <button type="button" wire:click="$set('showModal', false)" 
                                class="spectrum-Button spectrum-Button--outline spectrum-Button--secondary spectrum-Button--sizeM">
                            {{ __('catalog.cancel') }}
                        </button>
                        <button type="submit" 
                                class="spectrum-Button spectrum-Button--fill spectrum-Button--accent spectrum-Button--sizeM">
                            {{ __('catalog.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
