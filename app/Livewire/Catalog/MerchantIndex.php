<?php

namespace App\Livewire\Catalog;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Modules\Catalog\Models\Merchant;
use Modules\Catalog\Models\SubCategory;
use App\Models\User;
use Modules\Geography\Models\Street;
use Modules\Catalog\Services\MerchantService;
use Modules\Catalog\Data\CreateMerchantData;
use Modules\Catalog\Data\UpdateMerchantData;

#[Layout('components.layouts.admin')]
class MerchantIndex extends Component
{
    use WithPagination;

    protected MerchantService $service;

    public $search = '';
    public $showModal = false;
    public $editMode = false;
    public $editingId = null;

    // Form Fields
    public $name = '';
    public $user_id = '';
    public $sub_category_id = '';
    public $street_id = '';
    public $commission_rate = 0;

    protected $rules = [
        'name' => 'required|string|max:255',
        'user_id' => 'required|exists:users,id',
        'sub_category_id' => 'required|exists:merchants_sub_categories,id',
        'street_id' => 'required|exists:streets,id',
        'commission_rate' => 'required|numeric|min:0|max:100',
    ];

    public function boot(MerchantService $service)
    {
        $this->service = $service;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
        $this->editMode = false;
        $this->editingId = null;
    }

    public function openCreateModal()
    {
        $this->create();
    }

    public function edit($id)
    {
        $merchant = Merchant::findOrFail($id);
        $this->editingId = $merchant->id;
        $this->name = $merchant->name;
        $this->user_id = $merchant->user_id;
        $this->sub_category_id = $merchant->sub_category_id;
        $this->street_id = $merchant->street_id;
        $this->commission_rate = $merchant->commission_rate;
        $this->showModal = true;
        $this->editMode = true;
    }

    public function save()
    {
        $validated = $this->validate();

        if ($this->editMode) {
            $data = UpdateMerchantData::from($validated);
            $this->service->updateMerchant($this->editingId, $data);
            session()->flash('message', __('catalog.merchant_updated'));
        } else {
            $data = CreateMerchantData::from($validated);
            $this->service->createMerchant($data);
            session()->flash('message', __('catalog.merchant_created'));
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $this->service->deleteMerchant($id);
        session()->flash('message', __('catalog.merchant_deleted'));
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->editingId = null;
        $this->name = '';
        $this->user_id = '';
        $this->sub_category_id = '';
        $this->street_id = '';
        $this->commission_rate = 0;
        $this->resetErrorBag();
    }

    public function render()
    {
        $merchants = Merchant::query()
            ->with(['user', 'subCategory', 'street'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        // For Select Options
        // Note: For large datasets, we should use autocomplete/searchable select instead of loading all.
        // Keeping it simple for now as per "functional prototype" goal.
        $users = User::limit(50)->get(); 
        $subCategories = SubCategory::with('category')->get();
        $streets = Street::limit(50)->get();

        return view('livewire.catalog.merchant-index', [
            'merchants' => $merchants,
            'users' => $users,
            'subCategories' => $subCategories,
            'streets' => $streets,
        ]);
    }
}
