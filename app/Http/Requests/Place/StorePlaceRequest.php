<?php

declare(strict_types=1);

namespace App\Http\Requests\Place;

use Illuminate\Foundation\Http\FormRequest;

class StorePlaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'accessibility_description' => [
                'required',
                'string',
                'max:1000',
            ],
            'accessibility_feature_ids' => ['sometimes', 'array'],
            'accessibility_feature_ids.*' => [
                'integer',
                'exists:accessibility_features,id',
            ],
        ];
    }
}
