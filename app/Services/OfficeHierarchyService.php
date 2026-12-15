<?php

namespace App\Services;

use App\Models\AuditEvent;
use App\Models\Office;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Keeps office hierarchy edits atomic without changing approval-role mappings. */
final class OfficeHierarchyService
{
    private const INDEPENDENT_CODES = ['COMLAB', 'ISSO', 'PROPERTIES', 'GS'];

    public function hasFixedParent(Office $office): bool
    {
        return $office->code === 'LIGHTS_SOUNDS'
            || in_array($office->code, self::INDEPENDENT_CODES, true);
    }

    public function create(User $actor, array $data): Office
    {
        $this->authorize($actor);

        return DB::transaction(function () use ($actor, $data): Office {
            $directory = $this->lockedDirectory();
            $parentId = isset($data['parent_office_id']) ? (int) $data['parent_office_id'] : null;
            $this->validateParent($parentId, null, $directory);

            $code = Str::upper(Str::slug($data['name'], '_'));
            if ($code === '' || strlen($code) > 60 || $directory->contains('code', $code)) {
                throw ValidationException::withMessages([
                    'name' => 'Choose a distinct office name that can form an office code.',
                ]);
            }
            $office = Office::query()->create([
                'name' => $data['name'],
                'code' => $code,
                'parent_office_id' => $parentId,
                'manager_role_id' => null,
                'active' => true,
            ]);
            $this->audit($actor, 'office.created', $office, null);

            return $office;
        }, 3);
    }

    public function update(User $actor, Office $office, array $data): Office
    {
        $this->authorize($actor);

        return DB::transaction(function () use ($actor, $office, $data): Office {
            $directory = $this->lockedDirectory();
            $current = $directory->get($office->id);
            abort_unless($current, 404);
            $parentId = array_key_exists('parent_office_id', $data)
                ? ($data['parent_office_id'] === null ? null : (int) $data['parent_office_id'])
                : $current->parent_office_id;
            $this->validateParent($parentId, $current, $directory);

            $before = ['name' => $current->name, 'parent_office_id' => $current->parent_office_id];
            $current->update(['name' => $data['name'], 'parent_office_id' => $parentId]);
            $this->audit($actor, 'office.updated', $current, $before);

            return $current;
        }, 3);
    }

    /** Lock in stable order so two reciprocal updates cannot each pass cycle checks. */
    private function lockedDirectory(): Collection
    {
        return Office::query()->orderBy('id')->lockForUpdate()->get()->keyBy('id');
    }

    private function validateParent(?int $parentId, ?Office $office, Collection $directory): void
    {
        if ($office && in_array($office->code, self::INDEPENDENT_CODES, true) && $parentId !== null) {
            throw ValidationException::withMessages(['parent_office_id' => 'This office remains independent.']);
        }
        if ($office && $office->code === 'LIGHTS_SOUNDS') {
            $isso = $directory->firstWhere('code', 'ISSO');
            if (! $isso || $parentId !== (int) $isso->id) {
                throw ValidationException::withMessages(['parent_office_id' => 'Technical Support must remain under ISSO.']);
            }
        }
        if ($parentId === null) return;

        $parent = $directory->get($parentId);
        if (! $parent || ! $parent->active) {
            throw ValidationException::withMessages(['parent_office_id' => 'Select an active parent office.']);
        }
        $visited = [];
        while ($parent) {
            if ($office && (int) $parent->id === (int) $office->id) {
                throw ValidationException::withMessages(['parent_office_id' => 'An office cannot be placed beneath itself.']);
            }
            if (isset($visited[$parent->id])) {
                throw ValidationException::withMessages(['parent_office_id' => 'The office hierarchy contains a cycle.']);
            }
            $visited[$parent->id] = true;
            $parent = $parent->parent_office_id ? $directory->get($parent->parent_office_id) : null;
        }
    }

    private function authorize(User $actor): void
    {
        abort_unless($actor->active && $actor->role?->code === 'system_administrator', 403);
    }

    private function audit(User $actor, string $action, Office $office, ?array $before): void
    {
        AuditEvent::query()->create([
            'actor_id' => $actor->id,
            'actor_role_snapshot' => $actor->role?->code,
            'actor_department_snapshot' => $actor->department?->code,
            'action' => $action,
            'auditable_type' => Office::class,
            'auditable_id' => $office->id,
            'outcome' => 'success',
            'details' => ['before' => $before, 'after' => [
                'name' => $office->name,
                'code' => $office->code,
                'parent_office_id' => $office->parent_office_id,
            ]],
            'correlation_id' => (string) Str::uuid(),
            'occurred_at' => now(),
        ]);
    }
}
