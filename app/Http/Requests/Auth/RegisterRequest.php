<?php

namespace App\Http\Requests\Auth;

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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => "required|string|max:255",
            "email" => "required|email|max:255|unique:users,email,except,id",
            "password" => "required|string|min:6|max:16|confirmed",
            "password_confirmation" => "required|string|min:6|max:16",
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "Nama wajib diisi",
            "name.string" => "Nama harus berupa string",
            "name.max" => "Nama maksimal 255 karakter",

            "email.required" => "Email wajib diisi",
            "email.email" => "Format email tidak valid",
            "email.max" => "Email maksimal 255 karakter",
            "email.unique" => "Email sudah terdaftar",

            "password.required" => "Password wajib diisi",
            "password.string" => "Password harus berupa string",
            "password.min" => "Password minimal 6 karakter",
            "password.max" => "Password maksimal 16 karakter",
            
            "password.confirmed" => "Konfirmasi password tidak sesuai",
            "password_confirmation.required" => "Konfirmasi password wajib diisi",
            "password_confirmation.string" => "Konfirmasi password harus berupa string",
            "password_confirmation.min" => "Konfirmasi password minimal 6 karakter",
            "password_confirmation.max" => "Konfirmasi password maksimal 16 karakter",
        ];
    }
}
