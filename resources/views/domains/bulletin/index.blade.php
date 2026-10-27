@extends('layouts.app')

@section('title', '掲示板')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">掲示板</h2>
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

    @if($categories->isEmpty())
        <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
            カテゴリがまだありません。
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($categories as $category)
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="bg-indigo-50 px-4 py-3 border-b border-indigo-100">
                        <a href="{{ route('bulletin.category', $category->id) }}"
                           class="text-lg font-semibold text-indigo-700 hover:underline">
                            {{ $category->name }}
                        </a>
                        @if($category->description)
                            <p class="text-sm text-gray-500 mt-0.5">{{ $category->description }}</p>
                        @endif
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($category->posts as $post)
                            <div class="px-4 py-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        @if($post->is_pinned)
                                            <span class="inline-block bg-yellow-100 text-yellow-700 text-xs font-medium px-1.5 py-0.5 rounded mr-1">
                                                ピン留め
                                            </span>
                                        @endif
                                        <a href="{{ route('bulletin.posts.show', $post->id) }}"
                                           class="text-sm font-medium text-gray-800 hover:text-indigo-600 hover:underline">
                                            {{ $post->title }}
                                        </a>
                                    </div>
                                    <span class="text-xs text-gray-400 whitespace-nowrap">
                                        {{ $post->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $post->user->name }}</p>
                            </div>
                        @empty
                            <div class="px-4 py-3 text-sm text-gray-400">投稿がありません</div>
                        @endforelse
                    </div>
                    <div class="px-4 py-2 bg-gray-50 border-t border-gray-100">
                        <a href="{{ route('bulletin.category', $category->id) }}"
                           class="text-xs text-indigo-600 hover:underline">
                            すべての投稿を見る →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
