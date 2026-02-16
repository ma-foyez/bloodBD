<?php

declare(strict_types=1);

namespace App\Http\Controllers\Backend\Location;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\District;
use App\Models\Division;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index(): Renderable
    {
        $this->setBreadcrumbTitle(__('Areas'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.areas.index');
    }

    public function create(): Renderable
    {
        $divisions = Division::pluck('name', 'id')->toArray();

        $this->setBreadcrumbTitle(__('New Area'))
            ->addBreadcrumbItem(__('Areas'), route('admin.areas.index'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.areas.create', compact('divisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|string|max:255',
            'bn_name' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
        ]);

        Area::create($request->all());

        session()->flash('success', __('Area has been created.'));

        return redirect()->route('admin.areas.index');
    }

    public function edit(Area $area): Renderable
    {
        $divisions = Division::pluck('name', 'id')->toArray();
        // Preload district to get division_id
        $area->load('district');
        $currentDivisionId = $area->district ? $area->district->division_id : null;

        // Load districts for the current division if exists
        $districts = $currentDivisionId ? District::where('division_id', $currentDivisionId)->pluck('name', 'id')->toArray() : [];

        $this->setBreadcrumbTitle(__('Edit Area'))
            ->addBreadcrumbItem(__('Areas'), route('admin.areas.index'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.areas.edit', compact('area', 'divisions', 'districts', 'currentDivisionId'));
    }

    public function update(Request $request, Area $area): RedirectResponse
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|string|max:255',
            'bn_name' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
        ]);

        $area->update($request->all());

        session()->flash('success', __('Area has been updated.'));

        return redirect()->route('admin.areas.index');
    }

    public function destroy(Area $area): RedirectResponse
    {
        $area->delete();

        session()->flash('success', __('Area has been deleted.'));

        return redirect()->route('admin.areas.index');
    }
}
