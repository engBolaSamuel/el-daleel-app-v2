<?php

namespace App\Livewire\Geography;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Modules\Geography\Models\Center;
use Modules\Geography\Models\Area;
use Modules\Geography\Models\Province;

#[Layout('components.layouts.admin')]
class CenterIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $provinceFilter = '';
    public $areaFilter = '';
    public $showModal = false;
    public $editMode = false;
    public $editingId = null;
    public $centerId;
    public $area_id = '';
    public $name_en = '';
    public $name_ar = '';

    public $formProvinceId = '';

    protected $rules = [
        'area_id' => 'required|exists:areas,id',
        'name_en' => 'required|string|max:255',
        'name_ar' => 'required|string|max:255',
    ];

    public function updatingSearch() { $this->resetPage(); }
    public function updatingProvinceFilter() { 
        $this->areaFilter = '';
        $this->resetPage(); 
    }
    public function updatingAreaFilter() { $this->resetPage(); }

    public function updatedFormProvinceId()
    {
        $this->area_id = '';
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
        $center = Center::findOrFail($id);
        $this->centerId = $center->id;
        $this->editingId = $center->id;
        $this->area_id = $center->area_id;
        $this->name_en = $center->name_en;
        $this->name_ar = $center->name_ar;
        
        // Pre-fill cascading dropdowns
        $this->formProvinceId = $center->area->province_id;
        
        $this->showModal = true;
        $this->editMode = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editMode) {
            Center::findOrFail($this->centerId)->update([
                'area_id' => $this->area_id,
                'name_en' => $this->name_en,
                'name_ar' => $this->name_ar,
            ]);
            session()->flash('message', 'Center updated successfully.');
        } else {
            Center::create([
                'area_id' => $this->area_id,
                'name_en' => $this->name_en,
                'name_ar' => $this->name_ar,
            ]);
            session()->flash('message', 'Center created successfully.');
        }

        $this->closeModal();
    }

    public function update()
    {
        $this->save();
    }

    public function delete($id)
    {
        Center::findOrFail($id)->delete();
        session()->flash('message', 'Center deleted successfully.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->centerId = null;
        $this->area_id = '';
        $this->formProvinceId = '';
        $this->name_en = '';
        $this->name_ar = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        // Only show centers if area is selected
        $centers = null;
        if ($this->areaFilter) {
            $centers = Center::query()
                ->with('area.province')
                ->where('area_id', $this->areaFilter)
                ->when($this->search, fn($q) => $q->where(function($query) {
                    $query->where('name_en', 'like', '%'.$this->search.'%')
                          ->orWhere('name_ar', 'like', '%'.$this->search.'%');
                }))
                ->withCount('streets')
                ->latest()
                ->paginate(10);
        }

        $provinces = Province::orderBy('name_en')->get();
        
        // Filter areas by selected province (Table)
        $areas = collect();
        if ($this->provinceFilter) {
            $areas = Area::where('province_id', $this->provinceFilter)
                ->orderBy('name_en')
                ->get();
        }

        // Filter areas by selected province (Form)
        $formAreas = collect();
        if ($this->formProvinceId) {
            $formAreas = Area::where('province_id', $this->formProvinceId)
                ->orderBy('name_en')
                ->get();
        }

        return view('livewire.geography.center-index', compact('centers', 'areas', 'provinces', 'formAreas'));
    }
}
