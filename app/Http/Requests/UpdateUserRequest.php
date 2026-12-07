<?php


declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**Правила валидации для обновления пользователя*/
    public function rules(): array
    {
        // ID пользователя из маршрута: /users/{user}
        $userId = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            //пароль необязателен: пустая строка/null — «не менять»
            'password' => ['nullable', 'string', 'confirmed', Password::min(8)],
            'role' => ['required', 'string', 'in:student,teacher,admin'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'имя',
            'email' => 'электронная почта',
            'password' => 'пароль',
            'role' => 'роль',
        ];
    }
}
