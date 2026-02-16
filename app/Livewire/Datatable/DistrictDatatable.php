<?php

declare(strict_types=1);

namespace App\Livewire\Datatable;

use App\Models\District;
use App\Models\Division;
use Illuminate\Contracts\Support\Renderable;
use Spatie\QueryBuilder\QueryBuilder;

class DistrictDatatable extends Datatable
{
    public string $model = District::class;
    public string $division = '';

    public function getSearchbarPlaceholder(): string
    {
        return __('Search by name...');
    }

    public function updatingDivision()
    {
        $this->resetPage();
    }

    protected function getRouteParameters(): array
    {
        return [];
    }

    protected function getItemRouteParameters($item): array
    {
        return [
            'district' => $item->id,
        ];
    }

    protected function getFilters(): array
    {
        return [
            [
                'id' => 'division',
                'label' => __('Division'),
                'filterLabel' => __('Division'),
                'icon' => 'lucide:map',
                'allLabel' => __('All Divisions'),
                'options' => Division::pluck('name', 'id')->toArray(),
                'selected' => $this->division,
            ],
        ];
    }

    protected function getHeaders(): array
    {
        return [
            [
                'id' => 'name',
                'title' => __('Name'),
                'sortable' => true,
                'sortBy' => 'name',
            ],
            [
                'id' => 'bn_name',
                'title' => __('Bengali Name'),
                'sortable' => true,
                'sortBy' => 'bn_name',
            ],
            [
                'id' => 'division.name',
                'title' => __('Division'),
                'sortable' => false,
                // Sorting by related model column needs specific query builder config or custom sort callback, sticking to simple for now. 
                // Or I can leave sortBy empty.
            ],
            [
                'id' => 'url',
                'title' => __('URL'),
                'sortable' => true,
                'sortBy' => 'url',
            ],
            [
                'id' => 'actions',
                'title' => __('Actions'),
                'sortable' => false,
                'is_action' => true,
            ],
        ];
    }

    protected function buildQuery(): QueryBuilder
    {
        $query = QueryBuilder::for($this->model)
            ->with('division')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('bn_name', 'like', "%{$this->search}%");
                });
            })
            ->when($this->division, function ($query) {
                $query->where('division_id', $this->division);
            });

        return $this->sortQuery($query);
    }

    public function renderDivisionNameColumn(District $district): string
    {
        return $district->division->name ?? '-';
    }
}
