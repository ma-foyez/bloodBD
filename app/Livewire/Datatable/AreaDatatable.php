<?php

declare(strict_types=1);

namespace App\Livewire\Datatable;

use App\Models\Area;
use App\Models\District;
use Illuminate\Contracts\Support\Renderable;
use Spatie\QueryBuilder\QueryBuilder;

class AreaDatatable extends Datatable
{
    public string $model = Area::class;
    public string $district = '';

    public function getSearchbarPlaceholder(): string
    {
        return __('Search by name...');
    }

    public function updatingDistrict()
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
            'area' => $item->id,
        ];
    }

    protected function getFilters(): array
    {
        return [
            [
                'id' => 'district',
                'label' => __('District'),
                'filterLabel' => __('District'),
                'icon' => 'lucide:map-pin',
                'allLabel' => __('All Districts'),
                'options' => District::pluck('name', 'id')->toArray(),
                'selected' => $this->district,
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
                'id' => 'district.name',
                'title' => __('District'),
                'sortable' => false,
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
            ->with('district')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('bn_name', 'like', "%{$this->search}%");
                });
            })
            ->when($this->district, function ($query) {
                $query->where('district_id', $this->district);
            });

        return $this->sortQuery($query);
    }

    public function renderDistrictNameColumn(Area $area): string
    {
        return $area->district->name ?? '-';
    }
}
