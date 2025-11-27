<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
        "price" => "required|numeric|min:0",
        "qty" => "required|integer|min:0",
        "discount" => "nullable|numeric|min:0",
        "image" => "nullable|image|mimes:jpeg,jpg,png,gif|max:2048", // max 2MB
        "status" => "required|boolean",
        "description" => "nullable|string",
        "category_id" => "required|exists:categories,id",
        "brand_id" => "nullable|exists:brands,id",
    ];
    }
}
