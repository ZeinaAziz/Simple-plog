<?php

namespace App\Http\Requests\V1\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];

        if ($this->has('name')) {
            $data['name'] = trim($this->input('name'));
        }
        if ($this->has('email')) {
            $data['email'] = trim($this->input('email'));
        }

        $this->merge($data);
    }

    public function baseRules(): array
    {
        return [
            'name'     => 'string|max:255',
            'email'    => 'email|max:255',
            'password' => 'string|min:6',
        ];
    }

    public function rules(): array
    {
        return array_merge($this->baseRules(), [
            'name'     => 'required|' . $this->baseRules()['name'],
            'email'    => 'required|unique:users,email|' . $this->baseRules()['email'],
            'password' => 'required|confirmed|' . $this->baseRules()['password'],
        ]);
    }

    public function attributes(): array
    {
        return [
            'name'                  => 'User Name',
            'email'                 => 'Email Address',
            'password'              => 'Password',
            'password_confirmation' => 'Password Confirmation',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'              => 'The user name is required.',
            'name.string'                => 'The user name must be a string.',
            'name.max'                   => 'The user name may not be greater than :max characters.',

            'email.required'             => 'The email address is required.',
            'email.email'                => 'The email address must be a valid email.',
            'email.unique'               => 'This email address is already taken.',
            'email.max'                  => 'The email may not be greater than :max characters.',

            'password.required'          => 'The password is required.',
            'password.string'            => 'The password must be a string.',
            'password.min'               => 'The password must be at least :min characters.',
            'password.confirmed'         => 'The password confirmation does not match.',

            'password_confirmation.required' => 'The password confirmation is required.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'data'    => $validator->errors(),
        ], 422));
    }
}
