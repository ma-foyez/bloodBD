<?php

namespace App\Livewire\Backend\Location;

use App\Models\Area;
use App\Models\District;
use App\Models\Division;
use App\Models\Union;
use Livewire\Component;
use Livewire\WithPagination;

class UnionManager extends Component
{
    use WithPagination;

    public $name;
    public $bn_name;
    public $url;
    public $lat;
    public $lon;
    public $division_id = '';
    public $district_id = '';
    public $area_id = '';
    public $is_active = true;
    public $unionId;
    public bool $isModalOpen = false;
    public bool $isViewModalOpen = false;
    public $search = '';
    public $viewUnion = [];

    protected $rules = [
        'area_id' => 'required',
        'name' => 'required|string|max:255',
        'bn_name' => 'required|string|max:255',
        'url' => 'nullable|string|max:255',
        'lat' => 'nullable|string|max:255',
        'lon' => 'nullable|string|max:255',
        'is_active' => 'boolean',
    ];

    public function render()
    {
        $unions = Union::with('area')
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('bn_name', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('area_id')
            ->paginate(10);

        $districts = $this->division_id
            ? District::where('division_id', $this->division_id)->orderBy('name')->get()
            : [];

        $areas = $this->district_id
            ? Area::where('district_id', $this->district_id)->orderBy('name')->get()
            : [];

        return view('livewire.backend.location.union-manager', [
            'unions' => $unions,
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
        $this->viewUnion = [];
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
        $this->area_id = '';
        $this->is_active = true;
        $this->unionId = null;
    }

    public function store()
    {
        $this->validate();

        Union::updateOrCreate(['id' => $this->unionId], [
            'area_id' => $this->area_id,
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
        $this->area_id = '';
    }

    public function updatedDistrictId()
    {
        $this->area_id = '';
    }

    public function edit($id)
    {
        $union = Union::with('area.district.division')->findOrFail($id);
        $this->unionId = $id;
        $this->division_id = $union->area->district->division_id;
        $this->district_id = $union->area->district_id;
        $this->area_id = $union->area_id;
        $this->name = $union->name;
        $this->bn_name = $union->bn_name;
        $this->url = $union->url;
        $this->lat = $union->lat;
        $this->lon = $union->lon;
        $this->is_active = (bool) $union->is_active;

        $this->openModal();
    }

    public function view(int $id): void
    {
        $union = Union::with('area.district.division')->findOrFail($id);

        $this->viewUnion = [
            'division' => $union->area?->district?->division?->name,
            'district' => $union->area?->district?->name,
            'area' => $union->area?->name,
            'name' => $union->name,
            'bn_name' => $union->bn_name,
            'url' => $union->url,
            'lat' => $union->lat,
            'lon' => $union->lon,
            'is_active' => (bool) $union->is_active,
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
            Union::find($this->deleteId)->delete();
            $this->deleteId = null;
            $this->isDeleteModalOpen = false;
        }
    }
}
