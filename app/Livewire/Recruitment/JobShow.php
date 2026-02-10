<?php

namespace App\Livewire\Recruitment;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Modules\Recruitment\Models\Job;

#[Layout('components.layouts.admin')]
class JobShow extends Component
{
    public Job $job;

    public function mount($id)
    {
        $this->job = Job::with(['merchant', 'applications.user'])->findOrFail($id);
    }

    public function toggleStatus()
    {
        $this->job->update(['is_active' => !$this->job->is_active]);
        $status = $this->job->is_active ? __('recruitment.active') : __('recruitment.inactive');
        session()->flash('message', "Job status updated to {$status}.");
    }

    public function render()
    {
        return view('livewire.recruitment.job-show');
    }
}
