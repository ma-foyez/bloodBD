<?php

namespace App\Livewire\Backend\Location;

use App\Models\Area;
use App\Models\District;
use App\Models\Division;
use Livewire\Component;
use Livewire\WithPagination;

class AreaManager extends Component
{
    use WithPagination;

    public $name;
    public $bn_name;
    public $url;
    public $lat;
    public $lon;
    public $division_id = '';
    public $district_id = '';
    public $is_active = true;
    public $areaId;
    public bool $isModalOpen = false;
    public bool $isViewModalOpen = false;
    public $search = '';
    public $viewArea = [];

    protected $rules = [
        'district_id' => 'required',
        'name' => 'required|string|max:255',
        'bn_name' => 'required|string|max:255',
        'url' => 'nullable|string|max:255',
        'lat' => 'nullable|string|max:255',
        'lon' => 'nullable|string|max:255',
        'is_active' => 'boolean',
    ];

    public function render()
    {
        $areas = Area::with('district')
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('bn_name', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('district_id')
            ->paginate(10);

        $districts = $this->division_id
            ? District::where('division_id', $this->division_id)->orderBy('name')->get()
            : [];

        return view('livewire.backend.location.area-manager', [
            'areas' => $areas,
            'districts' => $districts,
        ]);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function getDivisionsProperty()
    {
        if (! $this->isModalOpen) {
            return collect();
        }

        return Division::orderBy('name')->get();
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
        $this->viewArea = [];
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->bn_name = '';
        $this->url = '';
        $this->lat = '';
        $this->lon = '';
        $this->division_id = '';
        $this->district_id = '';
        $this->is_active = true;
        $this->areaId = null;
    }

    public function store()
    {
        $this->validate();

        Area::updateOrCreate(['id' => $this->areaId], [
            'district_id' => $this->district_id,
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

    public function updatedDivisionId()
    {
        $this->district_id = '';
    }

    public function edit($id)
    {
        $area = Area::with('district.division')->findOrFail($id);
        $this->areaId = $id;
        $this->division_id = $area->district->division_id;
        $this->district_id = $area->district_id;
        $this->name = $area->name;
        $this->bn_name = $area->bn_name;
        $this->url = $area->url;
        $this->lat = $area->lat;
        $this->lon = $area->lon;
        $this->is_active = (bool) $area->is_active;

        $this->openModal();
    }

    public function view(int $id): void
    {
        $area = Area::with('district.division')->findOrFail($id);

        $this->viewArea = [
            'division' => $area->district?->division?->name,
            'district' => $area->district?->name,
            'name' => $area->name,
            'bn_name' => $area->bn_name,
            'url' => $area->url,
            'lat' => $area->lat,
            'lon' => $area->lon,
            'is_active' => (bool) $area->is_active,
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
            Area::find($this->deleteId)->delete();
            $this->deleteId = null;
            $this->isDeleteModalOpen = false;
        }
    }
}
