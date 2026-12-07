<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    /**Доступ к запросу уже ограничен маршрутом/мидлваром*/
    public function authorize(): bool
    {
        return true;
    }

    /**Правила валидации для создания пользователя*/
    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
            'role'     => ['required', 'string', 'in:student,teacher,admin'],
        ];
    }

    /**Человекочитаемые названия полей для сообщений об ошибках*/
    public function attributes(): array
    {
        return [
            'name'     => 'имя',
            'email'    => 'электронная почта',
            'password' => 'пароль',
            'role'     => 'роль',
        ];
    }
}
