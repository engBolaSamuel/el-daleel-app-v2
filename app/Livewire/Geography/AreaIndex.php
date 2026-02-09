<?php

namespace App\Livewire\Geography;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Modules\Geography\Models\Area;
use Modules\Geography\Models\Province;

#[Layout('components.layouts.admin')]
class AreaIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $provinceFilter = '';
    public $showModal = false;
    public $editMode = false;
    public $editingId = null;
    public $areaId;
    public $province_id = '';
    public $name_en = '';
    public $name_ar = '';

    protected $rules = [
        'province_id' => 'required|exists:provinces,id',
        'name_en' => 'required|string|max:255',
        'name_ar' => 'required|string|max:255',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingProvinceFilter()
    {
        $this->resetPage();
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
        $area = Area::findOrFail($id);
        $this->areaId = $area->id;
        $this->editingId = $area->id;
        $this->province_id = $area->province_id;
        $this->name_en = $area->name_en;
        $this->name_ar = $area->name_ar;
        $this->showModal = true;
        $this->editMode = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editMode) {
            $area = Area::findOrFail($this->areaId);
            $area->update([
                'province_id' => $this->province_id,
                'name_en' => $this->name_en,
                'name_ar' => $this->name_ar,
            ]);
            session()->flash('message', 'Area updated successfully.');
        } else {
            Area::create([
                'province_id' => $this->province_id,
                'name_en' => $this->name_en,
                'name_ar' => $this->name_ar,
            ]);
            session()->flash('message', 'Area created successfully.');
        }

        $this->closeModal();
    }

    public function update()
    {
        $this->save();
    }

    public function delete($id)
    {
        Area::findOrFail($id)->delete();
        session()->flash('message', 'Area deleted successfully.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->areaId = null;
        $this->province_id = '';
        $this->name_en = '';
        $this->name_ar = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        // Only show areas if province is selected
        $areas = null;
        if ($this->provinceFilter) {
            $areas = Area::query()
                ->with('province')
                ->where('province_id', $this->provinceFilter)
                ->when($this->search, function ($query) {
                    $query->where(function($q) {
                        $q->where('name_en', 'like', '%' . $this->search . '%')
                          ->orWhere('name_ar', 'like', '%' . $this->search . '%');
                    });
                })
                ->withCount('centers')
                ->latest()
                ->paginate(10);
        }

        $provinces = Province::orderBy('name_en')->get();

        return view('livewire.geography.area-index', [
            'areas' => $areas,
            'provinces' => $provinces
        ]);
    }
}
