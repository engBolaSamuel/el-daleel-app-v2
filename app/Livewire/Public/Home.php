<?php

namespace App\Livewire\Public;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Modules\Catalog\Models\Category;
use Modules\Catalog\Models\Merchant;

#[Layout('components.layouts.public')]
class Home extends Component
{
    public $searchQuery = '';

    public function search()
    {
        if ($this->searchQuery) {
            return redirect()->route('public.search', ['q' => $this->searchQuery]);
        }
    }

    public function render()
    {
        $featuredCategories = Category::withCount('merchants')
            ->orderByDesc('merchants_count')
            ->take(6)
            ->get();

        $latestMerchants = Merchant::with('mainCategory')
            ->latest()
            ->take(8)
            ->get();

        return view('livewire.public.home', [
            'featuredCategories' => $featuredCategories,
            'latestMerchants' => $latestMerchants,
        ]);
    }
}
