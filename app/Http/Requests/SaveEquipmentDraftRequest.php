<?php

namespace App\Http\Requests;

use App\Models\Request as SpaceRequest;
use App\Support\ReservationTimePolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveEquipmentDraftRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        foreach (['start', 'end'] as $prefix) {
            if ($this->exists($prefix.'_date') || $this->exists($prefix.'_time')) {
                $date = $this->input($prefix.'_date');
                $time = $this->input($prefix.'_time');
                $field = $prefix === 'start' ? 'starts_at' : 'ends_at';
                $this->merge([$field => filled($date) && filled($time) ? $date.'T'.$time : null]);
            }
        }
        $items = $this->input('items');
        if (is_array($items)) {
            $this->merge(['items' => array_map(fn ($quantity) => $quantity === '' || $quantity === null ? 0 : $quantity, $items)]);
        }
    }

    public function authorize(): bool
    {
        return $this->user()?->can('create', [SpaceRequest::class, 'Equipment']) ?? false;
    }

    public function rules(): array
    {
        return self::rulesFor($this);
    }

    public static function rulesFor(HttpRequest $request): array
    {
        return [
            'intent' => ['nullable', Rule::in(['draft', 'submit'])],
            'title' => ['nullable', 'string', 'max:255'],
            'purpose' => [Rule::requiredIf($request->input('intent') === 'submit'), 'nullable', 'string', 'max:10000'],
            'hide_event_details' => ['sometimes', 'boolean'],
            'starts_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'ends_at' => ['nullable', 'date_format:Y-m-d\TH:i', 'after:starts_at'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'items' => ['sometimes', 'array', 'max:50'],
            'items.*' => ['integer', 'min:0'],
            'items_present' => ['sometimes', 'in:1'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach (app(ReservationTimePolicy::class)->errors($this->input('starts_at'), $this->input('ends_at'), 'Equipment') as $field => $message) {
                $validator->errors()->add($field, $message);
            }
        });
    }
}
