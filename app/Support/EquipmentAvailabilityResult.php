<?php

namespace App\Support;

final readonly class EquipmentAvailabilityResult
{
    public function __construct(
        public int $total,
        public int $permanentUnavailable,
        public int $outstandingBorrowed,
        public int $temporaryPeak,
        public int $reservedPeak,
        public int $combinedPeak,
        public int $recordedBalance,
        public int $available,
        public bool $reservable,
        public array $conflicts = [],
    ) {}

    public function toArray(): array
    {
        return [
            'total' => $this->total,
            'permanent_unavailable' => $this->permanentUnavailable,
            'outstanding_borrowed' => $this->outstandingBorrowed,
            'temporary_peak' => $this->temporaryPeak,
            'reserved_peak' => $this->reservedPeak,
            'combined_peak' => $this->combinedPeak,
            'recorded_balance' => $this->recordedBalance,
            'available' => $this->available,
            'reservable' => $this->reservable,
            'conflicts' => array_map(fn (AvailabilityConflict $c) => $c->toArray(), $this->conflicts),
        ];
    }
}
