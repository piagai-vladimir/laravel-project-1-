<?php

namespace App\Http\Requests\student;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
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
            "first_name" => "required|string|max:255",
            "last_name" => "required|string|max:255",
            "email" => "required|string|email:rfc,dns|max:255|unique:students",
            "phone" => "required|string|max:20",
            "address" => "required|date|before:today",
            "is_active" => "required|boolean",

        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => "Email already exists",
            'birth_date.before' => "Birth date must be before today",
        ];
    }
}
