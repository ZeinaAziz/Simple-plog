<?php

namespace App\Http\Requests\V1\Category;

use Illuminate\Foundation\Http\FormRequest;

class BaseCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;  // All users can send the request
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name'        => $this->input('name') ? trim($this->input('name')) : null,
            'slug'        => $this->input('slug') ? trim($this->input('slug')) : null,
            'description' => $this->input('description') ? trim($this->input('description')) : null,
        ]);
    }

    public function attributes(): array
    {
        return [
            'name'        => 'Category Name',
            'slug'        => 'Slug',
            'description' => 'Description',
        ];
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255|unique:categories,name',
            'slug'        => 'required|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'The name field is required.',
            'name.string'          => 'The name must be a string.',
            'name.max'             => 'The name may not be greater than :max characters.',
            'name.unique'          => 'The name has already been taken.',

            'slug.required'        => 'The slug field is required.',
            'slug.string'          => 'The slug must be a string.',
            'slug.max'             => 'The slug may not be greater than :max characters.',
            'slug.unique'          => 'The slug has already been taken.',

            'description.string'   => 'The description must be a string.',
        ];
    }
}
