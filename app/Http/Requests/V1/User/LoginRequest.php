<?php

namespace App\Http\Requests\V1\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('name')) {
            $this->merge(['name'    => trim($this->input('name'))]);
        }
        if ($this->has('email')) {
            $this->merge(['email'   => trim($this->input('email'))]);
        }
    }

    public function rules(): array
    {
        return [
            'email'                 => 'required|email',
            'password'              => 'required',
        ];
    }

    public function attributes(): array
    {
        return [
            'email'                => 'Email Address',
            'password'             => 'Password',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'      => 'The email is required.',
            'password.required'   => 'The password is required.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success'             => false,
            'message'             => 'Validation failed',
            'data'                => $validator->errors(),
        ], 422));
    }
}
