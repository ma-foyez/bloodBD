<?php

declare(strict_types=1);

namespace App\Http\Controllers\Backend\Location;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index(): Renderable
    {
        $this->setBreadcrumbTitle(__('Divisions'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.divisions.index');
    }

    public function create(): Renderable
    {
        $this->setBreadcrumbTitle(__('New Division'))
            ->addBreadcrumbItem(__('Divisions'), route('admin.divisions.index'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.divisions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bn_name' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
        ]);

        Division::create($request->all());

        session()->flash('success', __('Division has been created.'));

        return redirect()->route('admin.divisions.index');
    }

    public function edit(Division $division): Renderable
    {
        $this->setBreadcrumbTitle(__('Edit Division'))
            ->addBreadcrumbItem(__('Divisions'), route('admin.divisions.index'));

        return $this->renderViewWithBreadcrumbs('backend.pages.location.divisions.edit', compact('division'));
    }

    public function update(Request $request, Division $division): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bn_name' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
        ]);

        $division->update($request->all());

        session()->flash('success', __('Division has been updated.'));

        return redirect()->route('admin.divisions.index');
    }

    public function destroy(Division $division): RedirectResponse
    {
        $division->delete();

        session()->flash('success', __('Division has been deleted.'));

        return redirect()->route('admin.divisions.index');
    }
}
