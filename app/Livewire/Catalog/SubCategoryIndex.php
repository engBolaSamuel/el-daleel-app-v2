<?php

namespace App\Livewire\Catalog;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Modules\Catalog\Models\SubCategory;
use Modules\Catalog\Models\Category;
use Illuminate\Support\Str;

#[Layout('components.layouts.admin')]
class SubCategoryIndex extends Component
{
    use WithPagination;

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
        $this->validate();

        $data = [
            'category_id' => $this->category_id,
            'name_en' => $this->name_en,
            'name_ar' => $this->name_ar,
            'slug' => Str::slug($this->name_en),
        ];

        if ($this->editMode) {
            $subCategory = SubCategory::findOrFail($this->editingId);
            $subCategory->update($data);
            session()->flash('message', __('catalog.sub_category_updated'));
        } else {
            SubCategory::create($data);
            session()->flash('message', __('catalog.sub_category_created'));
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        SubCategory::findOrFail($id)->delete();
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
