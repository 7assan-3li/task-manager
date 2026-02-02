<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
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
            'title' => 'sometimes|string|min:3',
            'description' => 'sometimes|nullable|string|max:255',
            'priority' => 'sometimes|integer|between:1,10'
        ];
    }

    public function messages(): array
    {
        return [
            'title.string' => 'A title most be string',
            'title.required' => 'A title most be more than 3 characters',
            'description.string' => 'A description most be string',
            'description.max' => 'A description most be less than 255 characters',
            'priority.integer' => 'A priority most be integer',
            'priority.between' => 'A priority most be between 1 and 10',
        ];
    }
}
