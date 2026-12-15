<?php

namespace App\Http\Requests;

use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Support\ReservationTimePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveServiceDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', [SpaceRequest::class, 'Service']) ?? false;
    }

    public function rules(): array
    {
        return [
            'intent' => ['nullable', Rule::in(['draft', 'submit'])],
            'title' => ['nullable', 'string', 'max:255'],
            'purpose' => ['nullable', 'string', 'max:10000'],
            'hide_event_details' => ['sometimes', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'service_resource_id' => self::serviceResourceRule(),
        ];
    }

    public static function serviceResourceRule(string $presence = 'nullable'): array
    {
        $officeIds = Office::query()
            ->where('code', 'LIGHTS_SOUNDS')
            ->where('active', true)
            ->whereHas('managerRole', function (Builder $query): void {
                $query->where('code', 'isso_lights_sounds');
            })
            ->select('id');

        return [
            $presence,
            'integer',
            Rule::exists('resources', 'id')
                ->where('kind', 'Service')
                ->where('active', true)
                ->whereIn('office_id', $officeIds),
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach (app(ReservationTimePolicy::class)->errors($this->input('starts_at'), $this->input('ends_at'), 'Service') as $field => $message) {
                $validator->errors()->add($field, $message);
            }
        });
    }
}
