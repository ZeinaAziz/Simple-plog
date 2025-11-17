<?php

namespace App\Http\Requests\V1\Category;

class StoreCategoryRequest extends baseCategoryRequest
{
    public function authorize(): bool
    {
        return auth()->check();  
    }

    public function rules(): array
    {
        return parent::rules();  
    }
}
