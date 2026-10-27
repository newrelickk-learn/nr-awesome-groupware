@extends('layouts.app')

@section('title', '投稿を編集 - 掲示板')

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <div>
        <a href="{{ route('bulletin.posts.show', $post->id) }}"
           class="text-sm text-indigo-600 hover:underline">&larr; 投稿に戻る</a>
        <h2 class="text-2xl font-bold text-gray-800 mt-1">投稿を編集</h2>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('bulletin.posts.update', $post->id) }}">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">
                        カテゴリ <span class="text-red-500">*</span>
                    </label>
                    <select id="category_id" name="category_id"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm
                                   @error('category_id') border-red-500 @enderror">
                        <option value="">カテゴリを選択してください</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                    {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                        タイトル <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title"
                           value="{{ old('title', $post->title) }}"
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm
                                  @error('title') border-red-500 @enderror">
                    @error('title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="body" class="block text-sm font-medium text-gray-700 mb-1">
                        本文 <span class="text-red-500">*</span>
                    </label>
                    <textarea id="body" name="body" rows="8"
                              class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm
                                     @error('body') border-red-500 @enderror">{{ old('body', $post->body) }}</textarea>
                    @error('body')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-between items-center">
                    <a href="{{ route('bulletin.posts.show', $post->id) }}"
                       class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">
                        キャンセル
                    </a>
                    <button type="submit"
                            class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
                        更新する
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
