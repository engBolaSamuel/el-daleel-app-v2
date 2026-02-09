<?php

namespace App\Livewire\Geography;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Modules\Geography\Models\Street;
use Modules\Geography\Models\Center;
use Modules\Geography\Models\Area;
use Modules\Geography\Models\Province;

#[Layout('components.layouts.admin')]
class StreetIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $provinceFilter = '';
    public $areaFilter = '';
    public $centerFilter = '';
    public $showModal = false;
    public $editMode = false;
    public $editingId = null;
    public $streetId;
    public $center_id = '';
    public $name_en = '';
    public $name_ar = '';

    protected $rules = [
        'center_id' => 'required|exists:centers,id',
        'name_en' => 'required|string|max:255',
        'name_ar' => 'required|string|max:255',
    ];

    public function updatingSearch() { $this->resetPage(); }
    public function updatingProvinceFilter() { 
        $this->areaFilter = ''; 
        $this->centerFilter = '';
        $this->resetPage(); 
    }
    public function updatingAreaFilter() { 
        $this->centerFilter = '';
        $this->resetPage(); 
    }
    public function updatingCenterFilter() { $this->resetPage(); }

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
        $street = Street::findOrFail($id);
        $this->streetId = $street->id;
        $this->editingId = $street->id;
        $this->center_id = $street->center_id;
        $this->name_en = $street->name_en;
        $this->name_ar = $street->name_ar;
        $this->showModal = true;
        $this->editMode = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editMode) {
            Street::findOrFail($this->streetId)->update([
                'center_id' => $this->center_id,
                'name_en' => $this->name_en,
                'name_ar' => $this->name_ar,
            ]);
            session()->flash('message', 'Street updated successfully.');
        } else {
            Street::create([
                'center_id' => $this->center_id,
                'name_en' => $this->name_en,
                'name_ar' => $this->name_ar,
            ]);
            session()->flash('message', 'Street created successfully.');
        }

        $this->closeModal();
    }

    public function update()
    {
        $this->save();
    }

    public function delete($id)
    {
        Street::findOrFail($id)->delete();
        session()->flash('message', 'Street deleted successfully.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->streetId = null;
        $this->center_id = '';
        $this->name_en = '';
        $this->name_ar = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        // Only show streets if center is selected
        $streets = null;
        if ($this->centerFilter) {
            $streets = Street::query()
                ->with('center.area.province')
                ->where('center_id', $this->centerFilter)
                ->when($this->search, fn($q) => $q->where(function($query) {
                    $query->where('name_en', 'like', '%'.$this->search.'%')
                          ->orWhere('name_ar', 'like', '%'.$this->search.'%');
                }))
                ->latest()
                ->paginate(10);
        }

        $provinces = Province::orderBy('name_en')->get();
        
        // Cascading filters
        $areas = collect();
        if ($this->provinceFilter) {
            $areas = Area::where('province_id', $this->provinceFilter)
                ->orderBy('name_en')
                ->get();
        }
            
        $centers = collect();
        if ($this->areaFilter) {
            $centers = Center::where('area_id', $this->areaFilter)
                ->orderBy('name_en')
                ->get();
        }

        return view('livewire.geography.street-index', compact('streets', 'centers', 'areas', 'provinces'));
    }
}
