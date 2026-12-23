@extends('layouts.app')

@section('title', $user->name . ' の個人情報')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('users.show', $user) }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; プロフィールに戻る</a>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-700">個人情報</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $user->name }}</p>
            </div>
            @if(Auth::id() === $user->id || Auth::user()->is_admin)
            <a href="{{ route('users.edit', $user) }}"
               class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">編集</a>
            @endif
        </div>

        <dl class="px-6 py-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach([
                'メールアドレス' => $user->email,
                '社員番号' => $user->employee_number,
                '携帯電話' => $user->mobile_phone,
                '生年月日' => $user->birth_date?->format('Y-m-d'),
                '住所' => $user->address,
                '緊急連絡先 氏名' => $user->emergency_contact_name,
                '緊急連絡先 続柄' => $user->emergency_contact_relation,
                '緊急連絡先 電話' => $user->emergency_contact_phone,
            ] as $label => $value)
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase">{{ $label }}</dt>
                <dd class="mt-1 text-sm text-gray-800">{{ $value ?: '-' }}</dd>
            </div>
            @endforeach
        </dl>
    </div>
</div>
@endsection
