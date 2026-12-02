<?php

namespace App\Http\Requests\Group;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => ['required', 'string', 'max:50', 'unique:groups,name'],
            'course'    => ['required', 'integer', 'min:1', 'max:65535'],
            'specialty' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Поле «Название» обязательно для заполнения.',
            'name.max'           => 'Поле «Название» не должно превышать 50 символов.',
            'name.unique'        => 'Группа с таким названием уже существует.',
            'course.required'    => 'Поле «Курс» обязательно для заполнения.',
            'course.integer'     => 'Поле «Курс» должно быть целым числом.',
            'specialty.required' => 'Поле «Специальность» обязательно для заполнения.',
        ];
    }
}
