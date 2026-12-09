<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            // Sesuaikan panjang NPM dengan format di kampusmu.
            'npm' => ['required', 'digits_between:8,15', 'unique:users,npm'],
            'telepon' => ['required', 'regex:/^\d{4}-\d{4}-\d{4}-\d{4}$/'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'captcha' => ['required', 'captcha'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'npm.digits_between' => 'NPM harus berupa angka (8-15 digit).',
            'npm.unique' => 'NPM ini sudah terdaftar.',
            'telepon.regex' => 'Format telepon harus xxxx-xxxx-xxxx-xxxx, contoh: 0812-3456-7890-1234.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'captcha.captcha' => 'Kode captcha salah.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}