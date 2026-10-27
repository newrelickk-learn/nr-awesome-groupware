@extends('layouts.app')

@section('title', $post->title . ' - 掲示板')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('bulletin.category', $post->category_id) }}"
           class="text-sm text-indigo-600 hover:underline">
            &larr; {{ $post->category->name }}
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    <!-- 投稿本文 -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap mb-2">
                        @if($post->is_pinned)
                            <span class="bg-yellow-100 text-yellow-700 text-xs font-medium px-2 py-0.5 rounded">
                                ピン留め
                            </span>
                        @endif
                        <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded">
                            {{ $post->category->name }}
                        </span>
                    </div>
                    <h1 class="text-xl font-bold text-gray-900">{{ $post->title }}</h1>
                    <div class="flex items-center gap-2 mt-1 text-sm text-gray-500">
                        <span>{{ $post->user->name }}</span>
                        <span>·</span>
                        <span>{{ $post->created_at->format('Y年m月d日 H:i') }}</span>
                        @if($post->updated_at->ne($post->created_at))
                            <span>·</span>
                            <span class="text-xs">（{{ $post->updated_at->format('Y/m/d H:i') }} 更新）</span>
                        @endif
                    </div>
                </div>
                @if($post->user_id === auth()->id())
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('bulletin.posts.edit', $post->id) }}"
                           class="text-sm text-indigo-600 hover:underline">編集</a>
                        <form method="POST" action="{{ route('bulletin.posts.destroy', $post->id) }}"
                              onsubmit="return confirm('この投稿を削除しますか？')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-sm text-red-500 hover:text-red-700">削除</button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="mt-4 prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap">{!! $post->body !!}</div>
        </div>
    </div>

    <!-- コメント一覧 -->
    <div class="space-y-3">
        <h3 class="text-lg font-semibold text-gray-800">
            コメント（{{ $post->comments->count() }}件）
        </h3>

        @forelse($post->comments as $comment)
            <div class="bg-white shadow rounded-lg p-4">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 text-sm">
                            <span class="font-medium text-gray-800">{{ $comment->user->name }}</span>
                            <span class="text-gray-400">·</span>
                            <span class="text-gray-500">{{ $comment->created_at->format('Y/m/d H:i') }}</span>
                        </div>
                        <p class="mt-1 text-sm text-gray-700 whitespace-pre-wrap">{{ $comment->body }}</p>
                    </div>
                    @if($comment->user_id === auth()->id())
                        <form method="POST" action="{{ route('bulletin.comments.destroy', $comment->id) }}"
                              onsubmit="return confirm('このコメントを削除しますか？')"
                              class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-xs text-red-500 hover:text-red-700">削除</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white shadow rounded-lg p-4 text-sm text-gray-500 text-center">
                まだコメントはありません。
            </div>
        @endforelse
    </div>

    <!-- コメント投稿フォーム -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-3">コメントを投稿</h3>
        <form method="POST" action="{{ route('bulletin.comments.store', $post->id) }}">
            @csrf
            <div class="space-y-3">
                <div>
                    <textarea name="body" rows="4"
                              placeholder="コメントを入力してください"
                              class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm
                                     @error('body') border-red-500 @enderror">{{ old('body') }}</textarea>
                    @error('body')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                            class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
                        コメントを投稿
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
