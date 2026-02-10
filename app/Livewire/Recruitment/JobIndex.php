<?php

namespace App\Livewire\Recruitment;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Modules\Recruitment\Models\Job;

#[Layout('components.layouts.admin')]
class JobIndex extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $jobs = Job::query()
            ->with(['merchant'])
            ->withCount('applications')
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                      ->orWhereHas('merchant', function ($q) {
                          $q->where('name', 'like', '%' . $this->search . '%');
                      });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.recruitment.job-index', [
            'jobs' => $jobs,
        ]);
    }
}
