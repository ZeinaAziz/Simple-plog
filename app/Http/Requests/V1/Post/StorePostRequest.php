<?php

namespace App\Http\Requests\V1\Post;

use Illuminate\Support\Facades\Auth;

class StorePostRequest extends BasePostRequest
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
