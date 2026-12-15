<?php

namespace App\Services;

use App\Models\EquipmentPropertyCode;
use App\Models\EquipmentSerialNumber;
use App\Models\EquipmentSetComponent;
use App\Models\EquipmentSetInstance;
use App\Models\Resource;
use App\Models\ResourceSerial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class EquipmentPropertyCodeService
{
    public function reserveResourceCode(Resource $resource, string $code, string $field = 'code'): void
    {
        $code = $this->normalize($code, $field);

        try {
            DB::transaction(function () use ($resource, $code, $field): void {
                $lockedResource = Resource::query()->whereKey($resource->id)->lockForUpdate()->firstOrFail();
                $this->assertNoCentralOwner($code, $lockedResource, $field);
                $this->assertNoMatchingResourceCode($code, $lockedResource, $field);

                EquipmentPropertyCode::query()->updateOrCreate([
                    'resource_id' => $lockedResource->id,
                ], [
                    'code' => $code,
                    'normalized_code' => mb_strtolower($code),
                    'set_instance_id' => null,
                    'component_id' => null,
                    'active' => true,
                ]);
            }, 3);
        } catch (QueryException $exception) {
            $this->throwDuplicateIfNeeded($exception, $field);
            throw $exception;
        }
    }

    public function reserveSetInstanceCode(EquipmentSetInstance $instance, string $code): void
    {
        $code = $this->normalize($code, 'property_code');

        try {
            DB::transaction(function () use ($instance, $code): void {
                $locked = EquipmentSetInstance::query()->whereKey($instance->id)->lockForUpdate()->firstOrFail();
                $this->assertNoCentralOwner($code, $locked, 'property_code');
                EquipmentPropertyCode::query()->updateOrCreate([
                    'set_instance_id' => $locked->id,
                ], [
                    'code' => $code,
                    'normalized_code' => mb_strtolower($code),
                    'resource_id' => null,
                    'component_id' => null,
                    'active' => true,
                ]);
            }, 3);
        } catch (QueryException $exception) {
            $this->throwDuplicateIfNeeded($exception, 'property_code');
            throw $exception;
        }
    }

    public function reserveComponentCode(EquipmentSetComponent $component, string $code): void
    {
        $code = $this->normalize($code, 'property_code');

        try {
            DB::transaction(function () use ($component, $code): void {
                $locked = EquipmentSetComponent::query()->whereKey($component->id)->lockForUpdate()->firstOrFail();
                $this->assertNoCentralOwner($code, $locked, 'property_code');
                EquipmentPropertyCode::query()->updateOrCreate([
                    'component_id' => $locked->id,
                ], [
                    'code' => $code,
                    'normalized_code' => mb_strtolower($code),
                    'resource_id' => null,
                    'set_instance_id' => null,
                    'active' => true,
                ]);
            }, 3);
        } catch (QueryException $exception) {
            $this->throwDuplicateIfNeeded($exception, 'property_code');
            throw $exception;
        }
    }

    public function reserveResourceSerial(ResourceSerial $serial, string $value, string $manufacturer): void
    {
        $this->reserveSerial($serial, $value, $manufacturer, 'resource_serial_id');
    }

    public function reserveComponentSerial(EquipmentSetComponent $component, string $value, string $manufacturer): void
    {
        $this->reserveSerial($component, $value, $manufacturer, 'component_id');
    }

    public function reserveSetInstanceSerial(EquipmentSetInstance $instance, string $value, string $manufacturer): void
    {
        $this->reserveSerial($instance, $value, $manufacturer, 'set_instance_id');
    }

    private function reserveSerial(Model $owner, string $value, string $manufacturer, string $ownerColumn): void
    {
        $normalizedSerial = mb_strtolower(trim($value));
        $manufacturerKey = mb_strtolower(trim($manufacturer));
        try {
            DB::transaction(function () use ($owner, $value, $normalizedSerial, $manufacturerKey, $ownerColumn): void {
                $lockedOwner = match (true) {
                    $owner instanceof ResourceSerial => ResourceSerial::query()->whereKey($owner->id)->lockForUpdate()->firstOrFail(),
                    $owner instanceof EquipmentSetComponent => EquipmentSetComponent::query()->whereKey($owner->id)->lockForUpdate()->firstOrFail(),
                    default => EquipmentSetInstance::query()->whereKey($owner->id)->lockForUpdate()->firstOrFail(),
                };
                EquipmentSerialNumber::query()->updateOrCreate([
                    $ownerColumn => $lockedOwner->id,
                ], [
                    'serial_number' => trim($value),
                    'normalized_serial' => $normalizedSerial,
                    'manufacturer_key' => $manufacturerKey,
                    'active' => true,
                ]);
            }, 3);
        } catch (QueryException $exception) {
            $this->throwSerialDuplicateIfNeeded($exception);
            throw $exception;
        }
    }

    private function throwSerialDuplicateIfNeeded(QueryException $exception): void
    {
        $driverCode = (int) ($exception->errorInfo[1] ?? 0);
        if ($driverCode === 1062 || str_contains($exception->getMessage(), 'Duplicate entry')) {
            throw ValidationException::withMessages([
                'serial_number' => 'This manufacturer serial number is already assigned to another identifiable equipment record.',
            ]);
        }
    }

    public function releaseOwner(Model $owner): void
    {
        $relation = match ($owner::class) {
            Resource::class => 'resource_id',
            EquipmentSetInstance::class => 'set_instance_id',
            EquipmentSetComponent::class => 'component_id',
            default => null,
        };
        if ($relation === null) {
            return;
        }
        EquipmentPropertyCode::query()->where($relation, $owner->id)->delete();
    }

    public function releaseSerialOwner(Model $owner): void
    {
        $relation = match ($owner::class) {
            ResourceSerial::class => 'resource_serial_id',
            EquipmentSetInstance::class => 'set_instance_id',
            EquipmentSetComponent::class => 'component_id',
            default => null,
        };
        if ($relation !== null) {
            EquipmentSerialNumber::query()->where($relation, $owner->id)->delete();
        }
    }

    private function normalize(string $code, string $field): string
    {
        $code = trim($code);
        if ($code === '') {
            throw ValidationException::withMessages([$field => 'Enter the institutional property identification code.']);
        }
        if (mb_strlen($code) > 150) {
            throw ValidationException::withMessages([$field => 'The property identification code must not exceed 150 characters.']);
        }

        return $code;
    }

    private function assertNoCentralOwner(string $code, Model $owner, string $field): void
    {
        $query = EquipmentPropertyCode::query()
            ->whereRaw('LOWER(TRIM(code)) = ?', [mb_strtolower($code)])
            ->lockForUpdate();
        $existing = $query->first();

        if ($existing) {
            $matchesOwner = match ($owner::class) {
                Resource::class => (int) $existing->resource_id === (int) $owner->id,
                EquipmentSetInstance::class => (int) $existing->set_instance_id === (int) $owner->id,
                EquipmentSetComponent::class => (int) $existing->component_id === (int) $owner->id,
                default => false,
            };
            if (! $matchesOwner) {
                throw ValidationException::withMessages([$field => 'This property identification code is already assigned to another system record.']);
            }
        }

        $matchingResource = Resource::query()
            ->where('kind', 'Equipment')
            ->whereRaw('LOWER(TRIM(code)) = ?', [mb_strtolower($code)])
            ->lockForUpdate()
            ->when($owner::class === Resource::class, fn ($query) => $query->whereKeyNot($owner->id))
            ->exists();
        if ($matchingResource) {
            throw ValidationException::withMessages([$field => 'This property identification code is already assigned to another system record.']);
        }
    }

    private function assertNoMatchingResourceCode(string $code, Resource $ignored, string $field): void
    {
        $exists = Resource::query()
            ->whereKeyNot($ignored->id)
            ->where('kind', 'Equipment')
            ->whereRaw('LOWER(TRIM(code)) = ?', [mb_strtolower($code)])
            ->lockForUpdate()
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([$field => 'This property identification code is already assigned to another system record.']);
        }
    }

    private function throwDuplicateIfNeeded(QueryException $exception, string $field): void
    {
        $driverCode = (int) ($exception->errorInfo[1] ?? 0);
        if ($driverCode === 1062 || str_contains($exception->getMessage(), 'Duplicate entry')) {
            throw ValidationException::withMessages([$field => 'This property identification code is already assigned to another system record.']);
        }
    }
}
