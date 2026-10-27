@extends('layouts.app')

@section('title', 'フォルダ作成')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        @if($parentFolder)
            <a href="{{ route('files.folders.show', $parentFolder->id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm">&larr; {{ $parentFolder->name }} に戻る</a>
        @else
            <a href="{{ route('files.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">&larr; ファイル管理に戻る</a>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">フォルダ作成</h2>

        @if($parentFolder)
            <p class="text-sm text-gray-500 mb-4">
                作成場所: <span class="font-medium text-gray-700">{{ $parentFolder->name }}</span>
            </p>
        @endif

        <form method="POST" action="{{ route('files.folders.store') }}">
            @csrf
            @if($parentFolder)
                <input type="hidden" name="parent_id" value="{{ $parentFolder->id }}">
            @endif

            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">フォルダ名 <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                       required>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    フォルダを作成
                </button>
                @if($parentFolder)
                    <a href="{{ route('files.folders.show', $parentFolder->id) }}"
                       class="bg-white text-gray-700 border border-gray-300 px-4 py-2 rounded-md hover:bg-gray-50 text-sm font-medium">
                        キャンセル
                    </a>
                @else
                    <a href="{{ route('files.index') }}"
                       class="bg-white text-gray-700 border border-gray-300 px-4 py-2 rounded-md hover:bg-gray-50 text-sm font-medium">
                        キャンセル
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
