@extends('layouts.app')

@section('title', '予定を作成')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">新しい予定を作成</h2>

        <form action="{{ route('calendar.events.store') }}" method="POST">
            @csrf

            <!-- タイトル -->
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700">タイトル <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title"
                       value="{{ old('title') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                       required>
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 説明 -->
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">説明</label>
                <textarea name="description" id="description" rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 場所 -->
            <div class="mb-4">
                <label for="location" class="block text-sm font-medium text-gray-700">場所</label>
                <input type="text" name="location" id="location"
                       value="{{ old('location') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 終日 -->
            <div class="mb-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="all_day" id="all_day" value="1"
                           {{ old('all_day') ? 'checked' : '' }}
                           class="rounded border-gray-300 text-indigo-600">
                    <span class="text-sm font-medium text-gray-700">終日</span>
                </label>
            </div>

            <!-- 開始日時 -->
            <div class="mb-4">
                <label for="start_at" class="block text-sm font-medium text-gray-700">開始日時 <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="start_at" id="start_at"
                       value="{{ old('start_at') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                       required>
                @error('start_at')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 終了日時 -->
            <div class="mb-4">
                <label for="end_at" class="block text-sm font-medium text-gray-700">終了日時 <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="end_at" id="end_at"
                       value="{{ old('end_at') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                       required>
                @error('end_at')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 参加者 -->
            <div class="mb-6">
                <label for="attendees" class="block text-sm font-medium text-gray-700">参加者（複数選択可）</label>
                <select name="attendees[]" id="attendees" multiple
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 h-32">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            {{ in_array($user->id, old('attendees', [])) ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500">Ctrl/Cmdキーを押しながらクリックで複数選択</p>
                @error('attendees')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('calendar.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                    キャンセル
                </a>
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    作成
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
