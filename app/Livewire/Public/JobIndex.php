<?php

namespace App\Livewire\Public;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Modules\Recruitment\Models\Job;
use Modules\Recruitment\Models\JobApplication;
use Illuminate\Support\Facades\Auth;

#[Layout('components.layouts.public')]
class JobIndex extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $cv;
    public $selectedJobId;
    public $showModal = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openApplicationModal($jobId)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $this->selectedJobId = $jobId;
        $this->showModal = true;
    }

    public function closeApplicationModal()
    {
        $this->showModal = false;
        $this->cv = null;
        $this->selectedJobId = null;
    }

    public function apply()
    {
        $this->validate([
            'cv' => 'required|mimes:pdf,doc,docx|max:2048', // 2MB Max
        ]);

        $path = $this->cv->store('cvs', 'public');

        JobApplication::create([
            'job_id' => $this->selectedJobId,
            'user_id' => Auth::id(),
            'cv_path' => $path,
            'cover_letter' => 'Applied via Portal',
            'status' => 'pending',
        ]);

        $this->closeApplicationModal();
        
        session()->flash('message', 'Application submitted successfully!');
    }

    public function render()
    {
        $jobs = Job::with('merchant.street.center.area.province')
            ->where('is_active', true)
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                      ->orWhereHas('merchant', function ($q) {
                          $q->where('name', 'like', '%' . $this->search . '%');
                      });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.public.job-index', [
            'jobs' => $jobs,
        ]);
    }
}
