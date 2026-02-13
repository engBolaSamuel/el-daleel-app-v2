<?php

namespace App\Livewire\Catalog;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Modules\Catalog\Models\SubCategory;
use Modules\Catalog\Models\Category;
use Modules\Catalog\Services\SubCategoryService;
use Modules\Catalog\Data\CreateSubCategoryData;
use Modules\Catalog\Data\UpdateSubCategoryData;

#[Layout('components.layouts.admin')]
class SubCategoryIndex extends Component
{
    use WithPagination;

    protected SubCategoryService $service;

    public $search = '';
    public $showModal = false;
    public $editMode = false;
    public $editingId = null;
    
    // Form Fields
    public $category_id = '';
    public $name_en = '';
    public $name_ar = '';

    protected $rules = [
        'category_id' => 'required|exists:merchants_categories,id',
        'name_en' => 'required|string|max:255',
        'name_ar' => 'required|string|max:255',
    ];

    public function boot(SubCategoryService $service)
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
        $subCategory = SubCategory::findOrFail($id);
        $this->editingId = $subCategory->id;
        $this->category_id = $subCategory->category_id;
        $this->name_en = $subCategory->name_en;
        $this->name_ar = $subCategory->name_ar;
        $this->showModal = true;
        $this->editMode = true;
    }

    public function save()
    {
        $validated = $this->validate();

        if ($this->editMode) {
            $data = UpdateSubCategoryData::from($validated);
            $this->service->updateSubCategory($this->editingId, $data);
            session()->flash('message', __('catalog.sub_category_updated'));
        } else {
            $data = CreateSubCategoryData::from($validated);
            $this->service->createSubCategory($data);
            session()->flash('message', __('catalog.sub_category_created'));
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $this->service->deleteSubCategory($id);
        session()->flash('message', __('catalog.sub_category_deleted'));
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->editingId = null;
        $this->category_id = '';
        $this->name_en = '';
        $this->name_ar = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        $subCategories = SubCategory::query()
            ->with('category')
            ->when($this->search, function ($query) {
                $query->where('name_en', 'like', '%' . $this->search . '%')
                      ->orWhere('name_ar', 'like', '%' . $this->search . '%');
            })
            ->withCount('merchants')
            ->latest()
            ->paginate(10);

        $categories = Category::all();

        return view('livewire.catalog.sub-category-index', [
            'subCategories' => $subCategories,
            'categories' => $categories,
        ]);
    }
}
