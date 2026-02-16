<?php

declare(strict_types=1);

namespace App\Http\Controllers\Backend\Location;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Division;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function index(): Renderable
    {
        $this->setBreadcrumbTitle(__('Districts'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.districts.index');
    }

    public function create(): Renderable
    {
        $divisions = Division::pluck('name', 'id')->toArray();

        $this->setBreadcrumbTitle(__('New District'))
            ->addBreadcrumbItem(__('Districts'), route('admin.districts.index'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.districts.create', compact('divisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required|string|max:255',
            'bn_name' => 'nullable|string|max:255',
            'lat' => 'nullable|string|max:255',
            'lon' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
        ]);

        District::create($request->all());

        session()->flash('success', __('District has been created.'));

        return redirect()->route('admin.districts.index');
    }

    public function edit(District $district): Renderable
    {
        $divisions = Division::pluck('name', 'id')->toArray();

        $this->setBreadcrumbTitle(__('Edit District'))
            ->addBreadcrumbItem(__('Districts'), route('admin.districts.index'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.districts.edit', compact('district', 'divisions'));
    }

    public function update(Request $request, District $district): RedirectResponse
    {
        $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required|string|max:255',
            'bn_name' => 'nullable|string|max:255',
            'lat' => 'nullable|string|max:255',
            'lon' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
        ]);

        $district->update($request->all());

        session()->flash('success', __('District has been updated.'));

        return redirect()->route('admin.districts.index');
    }

    public function destroy(District $district): RedirectResponse
    {
        $district->delete();

        session()->flash('success', __('District has been deleted.'));

        return redirect()->route('admin.districts.index');
    }
}
