<?php

namespace App\Domains\CalendarManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location'    => ['nullable', 'string', 'max:255'],
            'start_at'    => ['required', 'date'],
            'end_at'      => ['required', 'date', 'after_or_equal:start_at'],
            'all_day'     => ['nullable', 'boolean'],
            'attendees'   => ['nullable', 'array'],
            'attendees.*' => ['integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'        => 'タイトルは必須です。',
            'start_at.required'     => '開始日時は必須です。',
            'end_at.required'       => '終了日時は必須です。',
            'end_at.after_or_equal' => '終了日時は開始日時以降にしてください。',
        ];
    }
}
