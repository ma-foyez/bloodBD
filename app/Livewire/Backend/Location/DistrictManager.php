<?php

namespace App\Livewire\Backend\Location;

use App\Models\District;
use App\Models\Division;
use Livewire\Component;
use Livewire\WithPagination;

class DistrictManager extends Component
{
    use WithPagination;

    public $name;
    public $bn_name;
    public $url;
    public $lat;
    public $lon;
    public $division_id;
    public $is_active = true;
    public $districtId;
    public bool $isModalOpen = false;
    public bool $isViewModalOpen = false;
    public $search = '';
    public $viewDistrict = [];

    protected $rules = [
        'division_id' => 'required',
        'name' => 'required|string|max:255',
        'bn_name' => 'required|string|max:255',
        'url' => 'nullable|string|max:255',
        'lat' => 'nullable|string|max:255',
        'lon' => 'nullable|string|max:255',
        'is_active' => 'boolean',
    ];

    public function getDivisionsProperty()
    {
        if (! $this->isModalOpen) {
            return collect();
        }

        return Division::orderBy('name')->get();
    }

    public function render()
    {
        $districts = District::with('division')
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('bn_name', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('division_id')
            ->paginate(10);

        return view('livewire.backend.location.district-manager', [
            'districts' => $districts,
        ]);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal(): void
    {
        $this->isViewModalOpen = false;
        $this->isDeleteModalOpen = false;
        $this->isModalOpen = true;
    }

    public function openViewModal(): void
    {
        $this->isModalOpen = false;
        $this->isDeleteModalOpen = false;
        $this->isViewModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function closeViewModal(): void
    {
        $this->isViewModalOpen = false;
        $this->viewDistrict = [];
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->bn_name = '';
        $this->url = '';
        $this->lat = '';
        $this->lon = '';
        $this->division_id = '';
        $this->is_active = true;
        $this->districtId = null;
    }

    public function store()
    {
        $this->validate();

        District::updateOrCreate(['id' => $this->districtId], [
            'division_id' => $this->division_id,
            'name' => $this->name,
            'bn_name' => $this->bn_name,
            'url' => $this->url,
            'lat' => $this->lat,
            'lon' => $this->lon,
            'is_active' => (bool) $this->is_active,
        ]);

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $district = District::findOrFail($id);
        $this->districtId = $id;
        $this->division_id = $district->division_id;
        $this->name = $district->name;
        $this->bn_name = $district->bn_name;
        $this->url = $district->url;
        $this->lat = $district->lat;
        $this->lon = $district->lon;
        $this->is_active = (bool) $district->is_active;

        $this->openModal();
    }

    public function view(int $id): void
    {
        $district = District::with('division')->findOrFail($id);

        $this->viewDistrict = [
            'division' => $district->division?->name,
            'name' => $district->name,
            'bn_name' => $district->bn_name,
            'url' => $district->url,
            'lat' => $district->lat,
            'lon' => $district->lon,
            'is_active' => (bool) $district->is_active,
        ];

        $this->openViewModal();
    }

    public $deleteId = null;
    public $isDeleteModalOpen = false;

    public function confirmDelete($id): void
    {
        $this->deleteId = $id;
        $this->isModalOpen = false;
        $this->isViewModalOpen = false;
        $this->isDeleteModalOpen = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            District::find($this->deleteId)->delete();
            $this->deleteId = null;
            $this->isDeleteModalOpen = false;
        }
    }
}
