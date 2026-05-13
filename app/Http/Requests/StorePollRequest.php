<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question'    => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'category_id' => 'nullable|exists:categories,id',
            'is_anonymous'=> 'nullable|boolean',
            'expires_at'  => 'nullable|date|after:now',
            'options'     => 'required|array|min:2|max:10',
            'options.*'   => 'required|string|max:150',
        ];
    }

    public function messages(): array
    {
        return [
            'question.required'  => 'A question is required.',
            'options.required'   => 'At least 2 options are required.',
            'options.min'        => 'Provide at least 2 options.',
            'options.max'        => 'Maximum 10 options allowed.',
            'options.*.required' => 'Each option must have text.',
            'expires_at.after'   => 'Expiry must be a future date.',
        ];
    }
}
