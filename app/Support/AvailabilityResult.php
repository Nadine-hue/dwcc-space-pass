<?php

namespace App\Support;

final readonly class AvailabilityResult
{
    public function __construct(public bool $available, public array $conflicts = []) {}

    public function toArray(): array
    {
        return ['available' => $this->available, 'conflicts' => array_map(fn (AvailabilityConflict $c) => $c->toArray(), $this->conflicts)];
    }
}
