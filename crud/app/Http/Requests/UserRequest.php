<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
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
            'name' => ['required', 'min:10'],
            'email' => ['required', 'email'],
            'password' => ['required', Password::min(10)->mixedCase() //required at least one upcase and lowercase letter
                ->numbers()
                ->symbols()]
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Tên bắt buộc nhập.',
            'name.min'      => 'Tên ít nhất 10 ký tự.',
            'email.required' => 'Email bắt buộc nhập.',
            'email.email'   => 'Email không đúng định dạng',
            'password.min'  => 'Password ít nhất 10 ký tự.',
            'password.mixed_case' => 'password phải có chữ hoa và chữ thường.',
            'password.numbers'    => 'password phải có ít nhất 1 số.',
            'password.symbols'    => 'password phải có ít nhất 1 ký tự đặc biệt.'
        ];
    }
}