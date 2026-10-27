@extends('layouts.app')

@section('title', $category->name . ' - 掲示板')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('bulletin.index') }}"
               class="text-sm text-indigo-600 hover:underline">&larr; 掲示板トップ</a>
            <h2 class="text-2xl font-bold text-gray-800 mt-1">{{ $category->name }}</h2>
            @if($category->description)
                <p class="text-sm text-gray-500">{{ $category->description }}</p>
            @endif
        </div>
        <a href="{{ route('bulletin.posts.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
            + 投稿を作成
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    @if($posts->isEmpty())
        <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
            このカテゴリにはまだ投稿がありません。
        </div>
    @else
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="divide-y divide-gray-100">
                @foreach($posts as $post)
                    <div class="px-4 py-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    @if($post->is_pinned)
                                        <span class="bg-yellow-100 text-yellow-700 text-xs font-medium px-2 py-0.5 rounded">
                                            ピン留め
                                        </span>
                                    @endif
                                    <a href="{{ route('bulletin.posts.show', $post->id) }}"
                                       class="font-medium text-gray-900 hover:text-indigo-600 hover:underline">
                                        {{ $post->title }}
                                    </a>
                                </div>
                                <div class="flex items-center gap-2 mt-1 text-xs text-gray-500">
                                    <span>{{ $post->user->name }}</span>
                                    <span>·</span>
                                    <span>{{ $post->created_at->format('Y/m/d H:i') }}</span>
                                    <span>·</span>
                                    <span>コメント {{ $post->comments_count ?? 0 }} 件</span>
                                </div>
                            </div>
                            @if($post->user_id === auth()->id())
                                <div class="flex items-center gap-2 shrink-0">
                                    <a href="{{ route('bulletin.posts.edit', $post->id) }}"
                                       class="text-xs text-gray-500 hover:text-indigo-600">編集</a>
                                    <form method="POST" action="{{ route('bulletin.posts.destroy', $post->id) }}"
                                          onsubmit="return confirm('この投稿を削除しますか？')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs text-red-500 hover:text-red-700">削除</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            {{ $posts->links() }}
        </div>
    @endif
</div>
@endsection
