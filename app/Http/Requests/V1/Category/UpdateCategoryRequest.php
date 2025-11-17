<?php

namespace App\Http\Requests\V1\Category;

class UpdateCategoryRequest extends baseCategoryRequest
{
    public function authorize(): bool
    {
        $category = $this->route('category');  
        return auth()->check() && $category?->created_by === auth()->id(); 
    }

    public function rules(): array
    {
        $base = parent::rules();

        return [
            'name'        => 'sometimes|' . $base['name'],
            'slug'        => 'sometimes|' . $base['slug'],
            'description' => 'sometimes|' . $base['description'],
        ];
    }
}
