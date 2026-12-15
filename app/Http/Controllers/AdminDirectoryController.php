<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Request as SpaceRequest;
use App\Support\RequestStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

final class AdminDirectoryController extends Controller
{
    public function departments(): View
    {
        return view('admin.departments', ['departments' => Department::query()
            ->withCount('users')->with(['personnelAssignments' => fn ($query) => $query->where('active', true)->with(['user', 'role'])])
            ->orderBy('name')->get()]);
    }

    public function createDepartment(): View
    {
        return view('admin.department-form', ['department' => new Department]);
    }

    public function storeDepartment(Request $request): RedirectResponse
    {
        Department::create($this->validatedDepartment($request));
        return redirect()->route('admin.departments.index')->with('status', 'School added.');
    }

    public function editDepartment(Department $department): View
    {
        return view('admin.department-form', compact('department'));
    }

    public function updateDepartment(Request $request, Department $department): RedirectResponse
    {
        $department->update($this->validatedDepartment($request, $department));
        return redirect()->route('admin.departments.index')->with('status', 'School updated.');
    }

    public function toggleDepartment(Request $request, Department $department): RedirectResponse
    {
        $wasActive = (bool) $department->active;
        DB::transaction(function () use ($department, $wasActive): void {
            $locked = Department::query()->lockForUpdate()->findOrFail($department->id);
            if (! $wasActive) {
                $locked->update(['active' => true]);
                return;
            }

            $blockers = [];
            if ($locked->users()->where('active', true)->whereHas('role', fn ($query) => $query->where('code', 'student'))->exists()) {
                $blockers[] = 'active student accounts';
            }
            if ($locked->users()->where('active', true)->whereHas('role', fn ($query) => $query->whereIn('code', ['adviser', 'dean']))->exists()) {
                $blockers[] = 'active Adviser or Dean accounts';
            }
            if ($locked->personnelAssignments()->where('active', true)->exists()) {
                $blockers[] = 'active personnel assignments';
            }
            if (SpaceRequest::query()->where('department_id', $locked->id)->whereIn('status', RequestStatus::BLOCKING)->exists()) {
                $blockers[] = 'pending or ongoing requests';
            }
            if ($blockers !== []) {
                throw ValidationException::withMessages([
                    'active' => 'This school cannot be deactivated because it has '.implode(', ', $blockers).'. Resolve these records first; no accounts or requests were changed.',
                ]);
            }

            $locked->update(['active' => false]);
        });
        return back()->with('status', $wasActive ? 'School deactivated.' : 'School activated.');
    }

    private function validatedDepartment(Request $request, ?Department $department = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('departments', 'name')->ignore($department?->id)],
            'code' => ['required', 'string', 'max:50', 'uppercase', Rule::unique('departments', 'code')->ignore($department?->id)],
        ]);
    }
}
