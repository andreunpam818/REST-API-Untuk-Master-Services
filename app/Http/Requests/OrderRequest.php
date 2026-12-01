<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
            'customer_id' => 'required|string|max:255',
            'order_number' => 'required|string|max:255',
            'order_date' => 'required|date',
            'total_price' => 'required|numeric',
            'status' => 'required|string|in:pending,processing,completed,cancelled',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required' => 'Customer ID harus diisi.',
            'customer_id.string' => 'Customer ID harus berupa String.',
            'customer_id.max' => 'Customer ID max 255 characters.',

            'order_number.required' => 'Order Number harus diisi.',
            'order_number.string' => 'Order Number harus berupa String.',
            'order_number.max' => 'Order Number max 10 characters.',

            'order_date.required' => 'Order Date harus diisi.',
            'order_date.date' => 'Order Date harus berupa Date.',

            'total_price.required' => 'Total Price harus diisi.',
            'total_price.numeric' => 'Total Price harus berupa Angka.',

            'status.required' => 'Status harus diisi.',
            'status.string' => 'Status harus berupa String.',
            'status.in' => 'Status harus salah satu dari: pending, processing, completed, cancelled.',
        ];
    }
}
