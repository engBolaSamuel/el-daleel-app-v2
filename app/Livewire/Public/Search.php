<?php

namespace App\Livewire\Public;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Modules\Catalog\Models\Merchant;
use Modules\Catalog\Models\Category;
use Modules\Geography\Models\Province;

#[Layout('components.layouts.public')]
class Search extends Component
{
    use WithPagination;

    public $q = '';
    public $category_id = '';
    public $province_id = '';

    protected $queryString = [
        'q' => ['except' => ''],
        'category_id' => ['except' => ''],
        'province_id' => ['except' => ''],
    ];

    public function updating()
    {
        $this->resetPage();
    }

    public function render()
    {
        $merchants = Merchant::query()
            ->with(['subCategory.category', 'street.center.area.province'])
            ->when($this->q, function ($query) {
                $query->where('name', 'like', '%' . $this->q . '%')
                      ->orWhereHas('subCategory.category', function ($q) {
                          $q->where('name_en', 'like', '%' . $this->q . '%')
                            ->orWhere('name_ar', 'like', '%' . $this->q . '%');
                      });
            })
            ->when($this->category_id, function ($query) {
                $query->whereHas('subCategory', function ($q) {
                    $q->where('category_id', $this->category_id);
                });
            })
            // Location filtering logic would go here, assuming we have relationship
            ->paginate(12);

        $categories = Category::all();
        $provinces = Province::all();

        return view('livewire.public.search', [
            'merchants' => $merchants,
            'categories' => $categories,
            'provinces' => $provinces,
        ]);
    }
}
