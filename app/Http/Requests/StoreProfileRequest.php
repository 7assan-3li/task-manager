<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProfileRequest extends FormRequest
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
            //
            'phone' => 'nullable|string|min:3',
            'address' => 'nullable|string|max:255',
            'date_of_birth' => [
                'nullable ',
                Rule::date(),
            ],
            'bio' => 'nullable|string',
            'user_id' => 'required|integer|exists:users,id',
        ];
    }
}
