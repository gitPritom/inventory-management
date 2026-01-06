<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'min:2'],
            "email" => "required|email|unique:users,email",
            "password" => "required|min:4",
            "role" => [
                'nullable',          
                'string',           
                'alpha_dash',         
                'in:A,M,S,C,B', 
                'max:1'            
            ]
        ];
    }
}
