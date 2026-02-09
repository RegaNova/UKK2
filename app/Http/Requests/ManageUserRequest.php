<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ManageUserRequest extends FormRequest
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
        $user = $this->route('user');
        $userId = $user ? $user->id : null;

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            return [
                "name"=> "required|string|max:255",
                "email"=> "required|email|max:255|unique:users,email," . $userId,
                "password"=> "nullable|string|min:6|max:16",
                "role"=> "required|in:petugas,user",
            ];
        }

        return [
            "name"=> "required|string|max:255",
            "email"=> "required|email|max:255|unique:users,email",
            "password"=> "required|string|min:6|max:16",
            "role"=> "required|in:petugas,user",
        ];
    }

    public function messages(): array
    {
        return [
            "name.required"=> "Nama wajib diisi",
            "name.string"=> "Nama harus berupa string",
            "name.max"=> "Nama maksimal 255 karakter",

            "email.required"=> "Email wajib diisi",
            "email.email"=> "Format email tidak valid",
            "email.max"=> "Email maksimal 255 karakter",
            "email.unique"=> "Email sudah terdaftar",

            "password.required"=> "Password wajib diisi",
            "password.string"=> "Password harus berupa string",
            "password.min"=> "Password minimal 6 karakter",
            "password.max"=> "Password maksimal 16 karakter",

            "role.required"=> "Role wajib dipilih",
            "role.in"=> "Role tidak valid",
        ];
    }
}
