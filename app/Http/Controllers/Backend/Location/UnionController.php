<?php

declare(strict_types=1);

namespace App\Http\Controllers\Backend\Location;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\District;
use App\Models\Division;
use App\Models\Union;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UnionController extends Controller
{
    public function index(): Renderable
    {
        $this->setBreadcrumbTitle(__('Unions'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.unions.index');
    }

    public function create(): Renderable
    {
        $divisions = Division::pluck('name', 'id')->toArray();

        $this->setBreadcrumbTitle(__('New Union'))
            ->addBreadcrumbItem(__('Unions'), route('admin.unions.index'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.unions.create', compact('divisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'area_id' => 'required|exists:areas,id',
            'name' => 'required|string|max:255',
            'bn_name' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
        ]);

        Union::create($request->all());

        session()->flash('success', __('Union has been created.'));

        return redirect()->route('admin.unions.index');
    }

    public function edit(Union $union): Renderable
    {
        $divisions = Division::pluck('name', 'id')->toArray();

        // Preload relationships
        $union->load(['area.district.division']);

        $currentArea = $union->area;
        $currentDistrict = $currentArea ? $currentArea->district : null;
        $currentDivision = $currentDistrict ? $currentDistrict->division : null;

        $currentAreaId = $currentArea?->id;
        $currentDistrictId = $currentDistrict?->id;
        $currentDivisionId = $currentDivision?->id;

        // Load dependent lists if needed
        $districts = $currentDivisionId ? District::where('division_id', $currentDivisionId)->pluck('name', 'id')->toArray() : [];
        $areas = $currentDistrictId ? Area::where('district_id', $currentDistrictId)->pluck('name', 'id')->toArray() : [];

        $this->setBreadcrumbTitle(__('Edit Union'))
            ->addBreadcrumbItem(__('Unions'), route('admin.unions.index'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.unions.edit', compact(
            'union',
            'divisions',
            'districts',
            'areas',
            'currentDivisionId',
            'currentDistrictId'
        ));
    }

    public function update(Request $request, Union $union): RedirectResponse
    {
        $request->validate([
            'area_id' => 'required|exists:areas,id',
            'name' => 'required|string|max:255',
            'bn_name' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
        ]);

        $union->update($request->all());

        session()->flash('success', __('Union has been updated.'));

        return redirect()->route('admin.unions.index');
    }

    public function destroy(Union $union): RedirectResponse
    {
        $union->delete();

        session()->flash('success', __('Union has been deleted.'));

        return redirect()->route('admin.unions.index');
    }
}
