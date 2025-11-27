<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateProductDetailRequest extends FormRequest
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
            'sku'        => 'nullable|string|max:255',
            'barcode'    => 'nullable|string|max:255',
            'unit'       => 'required|string|max:100',
            'made_in'    => 'nullable|string|max:255',
            'exp_date'   => 'nullable|date',
            'product_id' => 'required|exists:products,id',
            'create_by'  => 'nullable',
        ];
    }
}
