<?php

namespace App\Http\Requests\Products;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class BrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Log::info('AUTH CHECK', [
        //     'token' => request()->bearerToken(),
        //     'user'  => auth('api')->user(),
        // ]);

        return [
            'name' => 'required|string|max:255|unique:brands,name',
            'logo' => ['required', 'mimes:jpg,jpeg,png,webp,gif']
        ];
    }
}
