<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Modules\Geography\Models\Province;
use Modules\Geography\Models\Area;
use Modules\Geography\Models\Center;
use Modules\Geography\Models\Street;

#[Layout('components.layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.dashboard', [
            'provincesCount' => Province::count(),
            'areasCount' => Area::count(),
            'centersCount' => Center::count(),
            'streetsCount' => Street::count(),
        ]);
    }
}
