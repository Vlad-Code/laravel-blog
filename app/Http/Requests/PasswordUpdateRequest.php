<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PasswordUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array{
        return [
            'current_password.current_password' => 'Текущий пароль введен неверно.',
            'password.confirmed' => 'Новый пароль и его подтверждение не совпадают.',
            'password.min' => 'Пароль должен быть не менее 8 символов.',
        ];
    }
}
