<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'nik' => 'required',
            'phone' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'alamat' => 'required',
            'jenis_kelamin' => 'required',
        ];
    }

    public function messages() {
        return [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'email wajib diisi',
            'password.required' => 'password wajib diisi',
            'nik.required' => 'Nik wajib diisi',
            'phone.required' => 'nomor telepon wajib diisi',
            'image.required|image|mimes:jpeg,png,jpg,gif,svg|max:2048' => 'image wajib diisi',
            'alamat.required' => 'alamat wajib diisi',
            'jenis_kelamin.required' => 'jenis kelamin wajib diisi',
        ];
    }
  
}
