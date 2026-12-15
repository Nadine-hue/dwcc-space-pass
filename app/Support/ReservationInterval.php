<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

final readonly class ReservationInterval
{
    public const TIMEZONE = 'Asia/Manila';

    public function __construct(public CarbonImmutable $startsAt, public CarbonImmutable $endsAt)
    {
        if ($this->endsAt->lessThanOrEqualTo($this->startsAt)) {
            throw new InvalidArgumentException('The reservation end must be later than its start.');
        }
    }

    public static function from(mixed $startsAt, mixed $endsAt): self
    {
        $timezone = config('app.timezone', self::TIMEZONE);
        $parse = static function (mixed $value) use ($timezone): CarbonImmutable {
            if ($value instanceof CarbonImmutable) {
                return $value->setTimezone($timezone);
            }
            if ($value instanceof \DateTimeInterface) {
                return CarbonImmutable::instance($value)->setTimezone($timezone);
            }
            if (! is_string($value) || trim($value) === '') {
                throw new InvalidArgumentException('Reservation times are required.');
            }
            if (preg_match('/\b(today|tomorrow|yesterday|next|last|ago|noon|midnight)\b/i', $value)) {
                throw new InvalidArgumentException('Relative reservation times are not accepted.');
            }
            try {
                return CarbonImmutable::parse($value, $timezone)->setTimezone($timezone);
            } catch (\Throwable $exception) {
                throw new InvalidArgumentException('Reservation time is malformed.', 0, $exception);
            }
        };

        return new self($parse($startsAt), $parse($endsAt));
    }

    public function overlaps(self $other): bool
    {
        return $this->startsAt->lessThan($other->endsAt) && $this->endsAt->greaterThan($other->startsAt);
    }

    public function intersection(self $other): ?self
    {
        if (! $this->overlaps($other)) {
            return null;
        }
        return new self(
            $this->startsAt->greaterThan($other->startsAt) ? $this->startsAt : $other->startsAt,
            $this->endsAt->lessThan($other->endsAt) ? $this->endsAt : $other->endsAt,
        );
    }
}
