<?php

declare(strict_types=1);

namespace App\Livewire\Datatable;

use App\Models\Division;
use Illuminate\Contracts\Support\Renderable;
use Spatie\QueryBuilder\QueryBuilder;

class DivisionDatatable extends Datatable
{
    public string $model = Division::class;

    public function getSearchbarPlaceholder(): string
    {
        return __('Search by name...');
    }

    protected function getRouteParameters(): array
    {
        return [];
    }

    protected function getItemRouteParameters($item): array
    {
        return [
            'division' => $item->id,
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
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('bn_name', 'like', "%{$this->search}%");
                });
            });

        return $this->sortQuery($query);
    }
}
