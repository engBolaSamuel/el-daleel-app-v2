<?php

namespace App\Livewire\Catalog;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Modules\Catalog\Models\Category;
use Illuminate\Support\Str;

#[Layout('components.layouts.admin')]
class CategoryIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editMode = false;
    public $editingId = null;
    public $name_en = '';
    public $name_ar = '';

    protected $rules = [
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
        $category = Category::findOrFail($id);
        $this->editingId = $category->id;
        $this->name_en = $category->name_en;
        $this->name_ar = $category->name_ar;
        $this->showModal = true;
        $this->editMode = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name_en' => $this->name_en,
            'name_ar' => $this->name_ar,
            'slug' => Str::slug($this->name_en),
        ];

        if ($this->editMode) {
            $category = Category::findOrFail($this->editingId);
            $category->update($data);
            session()->flash('message', __('catalog.category_updated'));
        } else {
            Category::create($data);
            session()->flash('message', __('catalog.category_created'));
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        Category::findOrFail($id)->delete();
        session()->flash('message', __('catalog.category_deleted'));
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->editingId = null;
        $this->name_en = '';
        $this->name_ar = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        $categories = Category::query()
            ->when($this->search, function ($query) {
                $query->where('name_en', 'like', '%' . $this->search . '%')
                      ->orWhere('name_ar', 'like', '%' . $this->search . '%');
            })
            ->withCount('subCategories')
            ->latest()
            ->paginate(10);

        return view('livewire.catalog.category-index', [
            'categories' => $categories
        ]);
    }
}
