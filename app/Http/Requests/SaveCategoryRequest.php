<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Policies\ResourcePolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $category = $this->route('category');

        return $category
            ? $this->user()?->can('update', $category) ?? false
            : $this->user()?->can('create', Category::class) ?? false;
    }

    public function rules(): array
    {
        $officeId = app(ResourcePolicy::class)->managerOffice($this->user())?->id;
        $collectionRule = Rule::exists('collections', 'id')->where('office_id', $officeId)->where('active', true);

        return [
            'collection_id' => ['required', 'integer', $collectionRule],
            'name' => ['required', 'string', 'max:150'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $collectionId = (int) $this->input('collection_id');
            $name = trim((string) $this->input('name'));
            if ($collectionId < 1 || $name === '') {
                return;
            }

            $category = $this->route('category');
            $exists = Category::query()
                ->where('collection_id', $collectionId)
                ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower($name)])
                ->when($category, fn ($query) => $query->whereKeyNot($category->id))
                ->exists();

            if ($exists) {
                $validator->errors()->add('name', 'This category name already exists in the selected collection.');
            }
        });
    }
}
