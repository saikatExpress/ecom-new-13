<?php

namespace App\Http\Requests\Backend\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('login') && is_string($this->login)) {
            $login = trim($this->login);

            $this->merge([
                'login' => filter_var($login, FILTER_VALIDATE_EMAIL) ? strtolower($login) : $login,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'login' => ['bail','required','string','max:255',
                function ($attribute, $value, $fail) {
                    if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        return;
                    }

                    if (! preg_match('/^01[3-9]\d{8}$/', $value)) {
                        $fail('Please enter a valid email address or Bangladeshi phone number.');
                    }
                },
            ],
            'password' => ['bail','required','string','min:6','max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Email address or phone number is required.',
            'login.string'   => 'Login identifier must be a valid string.',
            'login.max'      => 'Login identifier may not exceed 255 characters.',

            'password.required' => 'Password is required.',
            'password.string'   => 'Password must be a valid string.',
            'password.min'      => 'Password must be at least 6 characters.',
            'password.max'      => 'Password may not exceed 255 characters.',
        ];
    }
}
