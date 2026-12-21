@extends('layouts.app')

@section('title', $user->name . ' のプロフィール')

@section('content')
<div class="mb-6">
    <a href="{{ route('users.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; ユーザー一覧に戻る</a>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <!-- Profile card -->
    <div class="lg:col-span-1">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="text-center mb-6">
                @if($user->avatar)
                    <img class="h-24 w-24 rounded-full object-cover mx-auto" src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}">
                @else
                    <div class="h-24 w-24 rounded-full bg-indigo-100 flex items-center justify-center text-3xl font-medium text-indigo-700 mx-auto">
                        {{ mb_substr($user->name, 0, 1) }}
                    </div>
                @endif
                <h2 class="mt-4 text-xl font-semibold text-gray-800">{{ $user->name }}</h2>
                @if($user->is_admin)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">管理者</span>
                @endif
                @if(!$user->is_active)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 ml-1">無効</span>
                @endif
            </div>

            <dl class="space-y-3">
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">メール</dt>
                    <dd class="mt-1 text-sm text-gray-800">{{ $user->email }}</dd>
                </div>
                @foreach([
                    '社員番号' => $user->employee_number,
                    '役職' => $user->job_title,
                    '内線' => $user->extension,
                    '入社日' => $user->hired_at?->format('Y-m-d'),
                    '電話' => $user->phone,
                ] as $label => $value)
                @if($value)
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">{{ $label }}</dt>
                    <dd class="mt-1 text-sm text-gray-800">{{ $value }}</dd>
                </div>
                @endif
                @endforeach
                @if($user->organization)
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">所属組織</dt>
                    <dd class="mt-1 text-sm text-gray-800">
                        <a href="{{ route('organizations.show', $user->organization) }}" class="text-indigo-600 hover:text-indigo-800">
                            {{ $user->organization->name }}
                        </a>
                    </dd>
                </div>
                @endif
                @if($user->bio)
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">自己紹介</dt>
                    <dd class="mt-1 text-sm text-gray-800 whitespace-pre-wrap">{{ $user->bio }}</dd>
                </div>
                @endif
            </dl>

            @if(Auth::id() === $user->id || Auth::user()->is_admin)
            <div class="mt-6">
                <a href="{{ route('users.edit', $user) }}"
                   class="block w-full text-center bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    プロフィールを編集
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Organizations -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-base font-semibold text-gray-700">個人情報</h3>
            </div>
            <dl class="px-6 py-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach([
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

        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-base font-semibold text-gray-700">所属グループ ({{ $user->organizations->count() }})</h3>
            </div>
            @if($user->organizations->count() > 0)
            <ul class="divide-y divide-gray-200">
                @foreach($user->organizations as $org)
                <li class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <a href="{{ route('organizations.show', $org) }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                            {{ $org->name }}
                        </a>
                    </div>
                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $org->pivot->role }}</span>
                </li>
                @endforeach
            </ul>
            @else
            <div class="px-6 py-8 text-center text-sm text-gray-500">所属グループがありません。</div>
            @endif
        </div>
    </div>
</div>
@endsection
