<?php

namespace App\Domains\Communication\Messaging\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'recipient_id' => ['required', 'integer', 'exists:users,id'],
            'subject'      => ['required', 'string', 'max:255'],
            'body'         => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'recipient_id.required' => '宛先を選択してください。',
            'recipient_id.exists'   => '選択した宛先が存在しません。',
            'subject.required'      => '件名は必須です。',
            'body.required'         => '本文は必須です。',
        ];
    }
}
