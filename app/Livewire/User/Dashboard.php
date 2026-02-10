<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Modules\Recruitment\Models\JobApplication;

#[Layout('components.layouts.public')]
class Dashboard extends Component
{
    public function render()
    {
        $applications = JobApplication::with(['job.merchant'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('livewire.user.dashboard', [
            'applications' => $applications,
        ]);
    }
}
