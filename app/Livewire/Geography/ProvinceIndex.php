<?php

namespace App\Livewire\Geography;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Modules\Geography\Models\Province;
use Modules\Geography\Services\ProvinceService;
use Modules\Geography\Data\CreateProvinceData;
use Modules\Geography\Data\UpdateProvinceData;

#[Layout('components.layouts.admin')]
class ProvinceIndex extends Component
{
    use WithPagination;

    protected ProvinceService $service;

    public function boot(ProvinceService $service)
    {
        $this->service = $service;
    }

    public $search = '';
    public $showModal = false;
    public $editMode = false;
    public $editingId = null;
    public $provinceId;
    public $name_en = '';
    public $name_ar = '';

    protected $rules = [
        'name_en' => 'required|string|max:255',
        'name_ar' => 'required|string|max:255',
    ];

    public function updatingSearch()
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
        $province = Province::findOrFail($id);
        $this->provinceId = $province->id;
        $this->editingId = $province->id;
        $this->name_en = $province->name_en;
        $this->name_ar = $province->name_ar;
        $this->showModal = true;
        $this->editMode = true;
    }

    public function save()
    {
        $validated = $this->validate();

        if ($this->editMode) {
            $data = UpdateProvinceData::from($validated);
            $this->service->updateProvince($this->provinceId, $data);
            session()->flash('message', 'Province updated successfully.');
        } else {
            $data = CreateProvinceData::from($validated);
            $this->service->createProvince($data);
            session()->flash('message', 'Province created successfully.');
        }

        $this->closeModal();
    }

    public function update()
    {
        $this->save();
    }

    public function delete($id)
    {
        $this->service->deleteProvince($id);
        session()->flash('message', 'Province deleted successfully.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->provinceId = null;
        $this->name_en = '';
        $this->name_ar = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        $provinces = Province::query()
            ->when($this->search, function ($query) {
                $query->where('name_en', 'like', '%' . $this->search . '%')
                      ->orWhere('name_ar', 'like', '%' . $this->search . '%');
            })
            ->withCount('areas')
            ->latest()
            ->paginate(10);

        return view('livewire.geography.province-index', [
            'provinces' => $provinces
        ]);
    }
}
