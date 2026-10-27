@extends('layouts.app')

@section('title', '施設を予約')

@section('content')
<div class="max-w-xl">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold text-gray-800">施設を予約</h2>
        <a href="{{ route('facilities.show', $facility->id) }}" class="text-sm text-gray-500 hover:text-gray-700">← 施設詳細へ戻る</a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-5 p-3 bg-indigo-50 rounded-md">
            <p class="text-sm font-medium text-indigo-700">{{ $facility->name }}</p>
            @if($facility->location)
                <p class="text-xs text-indigo-500 mt-0.5">{{ $facility->location }}</p>
            @endif
        </div>

        <form method="POST" action="{{ route('facilities.reservations.store', $facility->id) }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">タイトル <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       placeholder="会議名・利用目的など"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">開始日時 <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="start_at" value="{{ old('start_at') }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('start_at') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">終了日時 <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="end_at" value="{{ old('end_at') }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('end_at') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">説明・備考</label>
                <textarea name="description" rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('facilities.show', $facility->id) }}"
                   class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50 text-sm font-medium">
                    キャンセル
                </a>
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    予約する
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
