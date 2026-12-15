<?php

namespace App\Support;

final readonly class AvailabilityConflict
{
    public function __construct(public string $code, public string $message, private ?int $sourceId = null) {}

    public function toArray(): array
    {
        return ['code' => $this->code, 'message' => $this->message];
    }
}
