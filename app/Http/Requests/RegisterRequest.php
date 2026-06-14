<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255','regex:/[А-ЯЁа-яё]/'],
            'email' => ['required','email','unique:users,email','max:255'],
            'password' => ['required','min:8','string', 'regex:/^(?=.*[0-9])(?=.*[!@#$&?_\-])[0-9a-zA-Z!@#$&?_\-]+$/i'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Поле ":attribute" обязательно для заполнения.',
            'name.string' => 'Поле ":attribute" должно быть строкой.',
            'name.max' => 'Поле ":attribute" не должно превышать :max символов.',
            'name.regex' => 'Поле :attribute должно содержать только символы кириллицы.',

            'email.required' => 'Поле ":attribute" обязательно для заполнения.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'email.unique' => 'Пользователь с таким ":attribute" уже зарегистрирован в системе.',

            'password.required' => 'Поле ":attribute" обязательно для заполнения.',
            'password.min' => 'Поле ":attribute" должно быть не менее :min символов.',
            'password.string' => 'Поле ":attribute" должно быть строкой.',
            'password.regex' => 'Пароль должен быть написан латиницей, содержать минимум одну цифру и один специальный символ (!@#$&?_-) без пробелов.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Имя',
            'email' => 'Email',
            'password' => 'Пароль',
        ];
    }
}
