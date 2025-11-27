<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            "name" => "required|string",
            "email" => "required|email",
            "role" => "required|in:admin,manager,sale",
            "password" => "nullable|string|min:6|confirmed", 
        ];
    }
}
