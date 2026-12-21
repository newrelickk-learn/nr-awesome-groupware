@extends('layouts.app')

@section('title', 'プロフィール編集')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('users.show', $user) }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; プロフィールに戻る</a>
    </div>

    <!-- Avatar upload -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-base font-semibold text-gray-700 mb-4">アバター画像</h2>
        <div class="flex items-center gap-4">
            @if($user->avatar)
                <img class="h-16 w-16 rounded-full object-cover" src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}">
            @else
                <div class="h-16 w-16 rounded-full bg-indigo-100 flex items-center justify-center text-2xl font-medium text-indigo-700">
                    {{ mb_substr($user->name, 0, 1) }}
                </div>
            @endif
            <form action="{{ route('users.avatar', $user) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-3">
                @csrf
                <input type="file" name="avatar" accept="image/*" required
                       class="text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    アップロード
                </button>
            </form>
        </div>
        @error('avatar')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Profile form -->
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-base font-semibold text-gray-700 mb-6">プロフィール情報</h2>

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md text-sm mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">名前 <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">電話番号</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            <div class="mb-4">
                <label for="mobile_phone" class="block text-sm font-medium text-gray-700 mb-1">携帯電話</label>
                <input type="text" id="mobile_phone" name="mobile_phone" value="{{ old('mobile_phone', $user->mobile_phone) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            <div class="mb-4">
                <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-1">生年月日</label>
                <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            <div class="mb-4">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">住所</label>
                <input type="text" id="address" name="address" value="{{ old('address', $user->address) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            <div class="mb-4">
                <label for="emergency_contact_name" class="block text-sm font-medium text-gray-700 mb-1">緊急連絡先 氏名</label>
                <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $user->emergency_contact_name) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            <div class="mb-4">
                <label for="emergency_contact_relation" class="block text-sm font-medium text-gray-700 mb-1">緊急連絡先 続柄</label>
                <input type="text" id="emergency_contact_relation" name="emergency_contact_relation" value="{{ old('emergency_contact_relation', $user->emergency_contact_relation) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            <div class="mb-4">
                <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-700 mb-1">緊急連絡先 電話</label>
                <input type="text" id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $user->emergency_contact_phone) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            <div class="mb-4">
                <label for="organization_id" class="block text-sm font-medium text-gray-700 mb-1">所属組織</label>
                <select id="organization_id" name="organization_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">なし</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}" {{ old('organization_id', $user->organization_id) == $org->id ? 'selected' : '' }}>
                            {{ $org->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">自己紹介</label>
                <textarea id="bio" name="bio" rows="4"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('users.show', $user) }}"
                   class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50 text-sm font-medium">
                    キャンセル
                </a>
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    更新
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
