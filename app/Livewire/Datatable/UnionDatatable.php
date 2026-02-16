<?php

declare(strict_types=1);

namespace App\Livewire\Datatable;

use App\Models\Area;
use App\Models\Union;
use Illuminate\Contracts\Support\Renderable;
use Spatie\QueryBuilder\QueryBuilder;

class UnionDatatable extends Datatable
{
    public string $model = Union::class;
    public string $area = '';

    public function getSearchbarPlaceholder(): string
    {
        return __('Search by name...');
    }

    public function updatingArea()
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
            'union' => $item->id,
        ];
    }

    protected function getFilters(): array
    {
        return [
            [
                'id' => 'area',
                'label' => __('Area'),
                'filterLabel' => __('Area'),
                'icon' => 'lucide:map-pin',
                'allLabel' => __('All Areas'),
                'options' => Area::pluck('name', 'id')->toArray(), // This might be too large list, but okay for now.
                'selected' => $this->area,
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
                'id' => 'area.name',
                'title' => __('Area'),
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
            ->with('area')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('bn_name', 'like', "%{$this->search}%");
                });
            })
            ->when($this->area, function ($query) {
                $query->where('area_id', $this->area);
            });

        return $this->sortQuery($query);
    }

    public function renderAreaNameColumn(Union $union): string
    {
        return $union->area->name ?? '-';
    }
}
