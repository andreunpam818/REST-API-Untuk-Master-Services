<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,'.$this->route('id'),
            'city' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama Customer Harus diisi.',
            'name.string' => 'Nama harus berupa String.',
            'name.max' => 'Nama Customer max 255 characters.',

            'email.required' => 'Email Customer harus diisi.',
            'email.email' => 'Email harus berupa Email.',
            'email.unique' => 'Email harus uniq menggunakan @.',

            'city.required' => 'Kota Harus diisi.',
            'city.string' => 'Kota harus berupa String.',
            'city.max' => 'Kota max 255 characters.',
        ];
    }
}
