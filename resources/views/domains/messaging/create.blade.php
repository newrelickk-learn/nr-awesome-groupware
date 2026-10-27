@extends('layouts.app')

@section('title', 'メッセージを作成')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">新規メッセージ</h2>

        <form action="{{ route('messages.store') }}" method="POST">
            @csrf

            <!-- 宛先 -->
            <div class="mb-4">
                <label for="recipient_id" class="block text-sm font-medium text-gray-700">宛先 <span class="text-red-500">*</span></label>
                <select name="recipient_id" id="recipient_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required>
                    <option value="">-- 選択してください --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            {{ old('recipient_id', $recipientId) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('recipient_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 件名 -->
            <div class="mb-4">
                <label for="subject" class="block text-sm font-medium text-gray-700">件名 <span class="text-red-500">*</span></label>
                <input type="text" name="subject" id="subject"
                       value="{{ old('subject') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                       required>
                @error('subject')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 本文 -->
            <div class="mb-6">
                <label for="body" class="block text-sm font-medium text-gray-700">本文 <span class="text-red-500">*</span></label>
                <textarea name="body" id="body" rows="8"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                          required>{{ old('body') }}</textarea>
                @error('body')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('messages.inbox') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                    キャンセル
                </a>
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    送信
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
