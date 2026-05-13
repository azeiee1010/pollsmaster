<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'option_id' => 'required|integer|exists:options,id',
        ];
    }

    public function messages(): array
    {
        return [
            'option_id.required' => 'Please select an option to vote.',
            'option_id.exists'   => 'The selected option is invalid.',
        ];
    }
}
