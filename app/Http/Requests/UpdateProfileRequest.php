<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class UpdateProfileRequest extends FormRequest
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
            'phone' => 'sometimes|nullable|string|min:3',
            'address' => 'sometimes|string|max:255',
            'date_of_birth' => [
                'nullable ',
                'sometimes',
                Rule::date(),
            ],
            'bio' => 'sometimes|nullable|string',
            'user_id' => 'sometimes|integer|exists:users,id',
        ];
    }
}
