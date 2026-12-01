<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'gt:0'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in([Service::STATUS_ACTIVE, Service::STATUS_INACTIVE])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama layanan harus diisi.',
            'name.max' => 'Nama layanan max 255 characters.',

            'price.required' => 'Harga layanan harus diisi.',
            'price.numeric' => 'Harga layanan harus berupa angka.',
            'price.gt' => 'Harga layanan harus lebih besar dari nol.',

            'duration_days.required' => 'Estimasi durasi harus diisi.',
            'duration_days.integer' => 'Estimasi durasi harus berupa bilangan bulat.',
            'duration_days.min' => 'Estimasi durasi minimal 1 hari.',

            'status.required' => 'Status harus dipilih.',
            'status.in' => 'Status harus Active atau Inactive.',
        ];
    }
}
