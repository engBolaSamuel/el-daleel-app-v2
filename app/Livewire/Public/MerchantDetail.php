<?php

namespace App\Livewire\Public;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Modules\Catalog\Models\Merchant;

#[Layout('components.layouts.public')]
class MerchantDetail extends Component
{
    public Merchant $merchant;

    public function mount($id)
    {
        $this->merchant = Merchant::with(['products', 'jobs' => function($q) {
            $q->where('is_active', true);
        }, 'street.center.area.province', 'subCategory.category'])->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.public.merchant-detail');
    }
}
