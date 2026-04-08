<?php

namespace App\Livewire\Backend\Location;

use App\Models\Division;
use Livewire\Component;
use Livewire\WithPagination;

class DivisionManager extends Component
{
    use WithPagination;

    public $name;
    public $bn_name;
    public $url;
    public $lat;
    public $lon;
    public $is_active = true;
    public $divisionId;
    public bool $isModalOpen = false;
    public bool $isViewModalOpen = false;
    public $search = '';
    public $viewDivision = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'bn_name' => 'required|string|max:255',
        'url' => 'nullable|string|max:255',
        'lat' => 'nullable|string|max:255',
        'lon' => 'nullable|string|max:255',
        'is_active' => 'boolean',
    ];

    public function render()
    {
        $divisions = Division::query()
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('bn_name', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.backend.location.division-manager', [
            'divisions' => $divisions,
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
        $this->viewDivision = [];
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->bn_name = '';
        $this->url = '';
        $this->lat = '';
        $this->lon = '';
        $this->is_active = true;
        $this->divisionId = null;
    }

    public function store()
    {
        $this->validate();

        Division::updateOrCreate(['id' => $this->divisionId], [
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
        $division = Division::findOrFail($id);
        $this->divisionId = $id;
        $this->name = $division->name;
        $this->bn_name = $division->bn_name;
        $this->url = $division->url;
        $this->lat = $division->lat;
        $this->lon = $division->lon;
        $this->is_active = (bool) $division->is_active;

        $this->openModal();
    }

    public function view(int $id): void
    {
        $division = Division::findOrFail($id);

        $this->viewDivision = [
            'name' => $division->name,
            'bn_name' => $division->bn_name,
            'url' => $division->url,
            'lat' => $division->lat,
            'lon' => $division->lon,
            'is_active' => (bool) $division->is_active,
        ];

        $this->openViewModal();
    }

    public $deleteId = null;
    public $isDeleteModalOpen = false;

    // ... (existing helper methods)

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
            Division::find($this->deleteId)->delete();
            $this->deleteId = null;
            $this->isDeleteModalOpen = false;
        }
    }
}
