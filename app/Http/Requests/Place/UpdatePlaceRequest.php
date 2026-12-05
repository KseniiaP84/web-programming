<?php

declare(strict_types=1);

namespace App\Http\Requests\Place;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'min:2', 'max:255'],
            'category_id' => ['sometimes', 'required', 'exists:categories,id'],
            'address' => ['sometimes', 'required', 'string', 'max:255'],
            'city' => ['sometimes', 'required', 'string', 'max:100'],
            'accessibility_description' => [
                'sometimes',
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
