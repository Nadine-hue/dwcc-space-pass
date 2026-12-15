<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Services\OfficeHierarchyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class AdminOfficeController extends Controller
{
    public function index(): View
    {
        return view('admin.offices.index', [
            'offices' => Office::query()->with(['parentOffice', 'managerRole'])
                ->withCount(['users', 'resources'])->orderBy('name')->get(),
        ]);
    }

    public function create(OfficeHierarchyService $hierarchy): View
    {
        return $this->form(new Office, $hierarchy);
    }

    public function edit(Office $office, OfficeHierarchyService $hierarchy): View
    {
        return $this->form($office, $hierarchy);
    }

    public function store(Request $request, OfficeHierarchyService $hierarchy): RedirectResponse
    {
        $hierarchy->create($request->user(), $this->validated($request));

        return redirect()->route('admin.offices.index')->with('status', 'Office added.');
    }

    public function update(Request $request, Office $office, OfficeHierarchyService $hierarchy): RedirectResponse
    {
        $hierarchy->update($request->user(), $office, $this->validated($request, $office));

        return redirect()->route('admin.offices.index')->with('status', 'Office updated.');
    }

    private function form(Office $office, OfficeHierarchyService $hierarchy): View
    {
        return view('admin.offices.form', [
            'office' => $office,
            'parents' => Office::query()->where('active', true)->when($office->exists,
                fn ($query) => $query->where('id', '!=', $office->id))->orderBy('name')->get(),
            'fixedParent' => $office->exists && $hierarchy->hasFixedParent($office),
        ]);
    }

    private function validated(Request $request, ?Office $office = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('offices', 'name')->ignore($office?->id)],
            'parent_office_id' => ['nullable', 'integer', Rule::exists('offices', 'id')->where('active', true)],
        ]);
    }

}
