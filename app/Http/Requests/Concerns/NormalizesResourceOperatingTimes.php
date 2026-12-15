<?php

namespace App\Http\Requests\Concerns;

trait NormalizesResourceOperatingTimes
{
    private function normalizeResourceOperatingTimes(): void
    {
        foreach (['opening_time', 'closing_time'] as $field) {
            $value = $this->input($field);
            if (is_string($value) && preg_match('/^((?:[01]\d|2[0-3]):[0-5]\d):00$/', $value, $matches)) {
                $this->merge([$field => $matches[1]]);
            }
        }
    }

    private function validateOperatingTimeOrder(\Illuminate\Validation\Validator $validator, bool $isFacility): void
    {
        if (! $isFacility || $validator->errors()->has('opening_time') || $validator->errors()->has('closing_time')) {
            return;
        }

        $opening = $this->input('opening_time');
        $closing = $this->input('closing_time');
        if (filled($opening) && filled($closing) && $closing <= $opening) {
            $validator->errors()->add('closing_time', 'Closing time must be later than opening time.');
        }
    }
}
