<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveCategoryRequest;
use App\Http\Requests\SaveCollectionRequest;
use App\Models\AuditEvent;
use App\Models\Category;
use App\Models\Collection;
use App\Policies\ResourcePolicy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventoryCatalogController extends Controller
{
    public function index(Request $request, ResourcePolicy $resources): View
    {
        $office = $resources->managerOffice($request->user());
        abort_unless($office, 403);

        return view('resources.catalog', [
            'collections' => Collection::query()->where('office_id', $office->id)
                ->with(['categories.resources'])->orderBy('name')->get(),
            'office' => $office,
        ]);
    }

    public function storeCollection(SaveCollectionRequest $request, ResourcePolicy $resources): RedirectResponse
    {
        $office = $resources->managerOffice($request->user());
        abort_unless($office, 403);

        $collection = Collection::create($request->validated() + [
            'office_id' => $office->id,
            'active' => true,
        ]);
        $this->audit($request, 'inventory.collection_created', $collection);

        return back()->with('status', 'Collection created.');
    }

    public function updateCollection(SaveCollectionRequest $request, Collection $collection): RedirectResponse
    {
        $collection->update($request->validated());
        $this->audit($request, 'inventory.collection_updated', $collection);

        return back()->with('status', 'Collection updated.');
    }

    public function destroyCollection(Request $request, Collection $collection): RedirectResponse
    {
        abort_unless($request->user()->can('delete', $collection), 403);
        $this->confirmPassword($request);

        if ($collection->categories()->exists() || $collection->resources()->exists()) {
            throw ValidationException::withMessages([
                'collection' => 'Move or remove the collection categories and equipment before deleting it.',
            ]);
        }

        DB::transaction(function () use ($request, $collection): void {
            $locked = Collection::query()->whereKey($collection->id)->lockForUpdate()->firstOrFail();
            $this->audit($request, 'inventory.collection_deleted', $locked);
            $locked->delete();
        });

        return back()->with('status', 'Collection deleted.');
    }

    public function storeCategory(SaveCategoryRequest $request): RedirectResponse|JsonResponse
    {
        $category = DB::transaction(function () use ($request): Category {
            $collection = Collection::query()
                ->whereKey((int) $request->validated('collection_id'))
                ->lockForUpdate()
                ->firstOrFail();
            abort_unless((int) $collection->office_id === (int) app(ResourcePolicy::class)->managerOffice($request->user())?->id, 403);

            $category = Category::query()->create([
                'collection_id' => $collection->id,
                'name' => trim((string) $request->validated('name')),
                'active' => true,
            ]);
            $this->audit($request, 'inventory.category_created', $category);

            return $category;
        }, 3);

        if ($request->expectsJson()) {
            return response()->json([
                'category' => ['id' => $category->id, 'name' => $category->name],
                'status' => 'Category created.',
            ]);
        }

        return back()->with('status', 'Category created.');
    }

    public function updateCategory(SaveCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update(['name' => trim((string) $request->validated('name'))]);
        $this->audit($request, 'inventory.category_updated', $category);

        return back()->with('status', 'Category updated.');
    }

    public function toggleCategory(Request $request, Category $category): RedirectResponse
    {
        abort_unless($request->user()->can('update', $category), 403);

        $category = DB::transaction(function () use ($request, $category): Category {
            $collection = Collection::query()->whereKey($category->collection_id)->lockForUpdate()->firstOrFail();
            abort_unless((int) $collection->office_id === (int) app(ResourcePolicy::class)->managerOffice($request->user())?->id, 403);

            $locked = Category::query()->whereKey($category->id)->lockForUpdate()->firstOrFail();
            $locked->update(['active' => ! $locked->active]);
            $this->audit($request, $locked->active ? 'inventory.category_activated' : 'inventory.category_deactivated', $locked);

            return $locked;
        }, 3);

        return back()->with('status', 'Category '.($category->active ? 'activated' : 'deactivated').'.');
    }

    public function destroyCategory(Request $request, Category $category): RedirectResponse
    {
        abort_unless($request->user()->can('delete', $category), 403);
        $this->confirmPassword($request);

        if ($category->resources()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'Reassign or deactivate the equipment using this category before deleting it.',
            ]);
        }

        DB::transaction(function () use ($request, $category): void {
            $locked = Category::query()->whereKey($category->id)->lockForUpdate()->firstOrFail();
            $this->audit($request, 'inventory.category_deleted', $locked);
            $locked->delete();
        });

        return back()->with('status', 'Category deleted.');
    }

    private function confirmPassword(Request $request): void
    {
        $validated = $request->validate(['password' => ['required', 'string']]);
        if (! Hash::check($validated['password'], $request->user()->password)) {
            throw ValidationException::withMessages(['password' => 'The current password is incorrect.']);
        }
    }

    private function audit(Request $request, string $action, object $subject): void
    {
        AuditEvent::create([
            'actor_id' => $request->user()->id,
            'actor_role_snapshot' => $request->user()->role?->code,
            'actor_department_snapshot' => $request->user()->department?->code,
            'action' => $action,
            'auditable_type' => $subject::class,
            'auditable_id' => $subject->getKey(),
            'outcome' => 'success',
            'details' => ['name' => $subject->name],
            'correlation_id' => (string) Str::uuid(),
            'occurred_at' => now(),
        ]);
    }
}
