<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductDetailRequest extends FormRequest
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
            'barcode' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'made_in' => 'nullable|string|max:100',
            'exp_date' => 'nullable|date',
            'product_id' => 'required|exists:products,id',
        ];
    }
}
