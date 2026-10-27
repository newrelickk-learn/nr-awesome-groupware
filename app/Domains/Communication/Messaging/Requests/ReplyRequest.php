<?php

namespace App\Domains\Communication\Messaging\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => '本文は必須です。',
        ];
    }
}
