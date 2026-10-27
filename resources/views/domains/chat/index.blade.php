@extends('layouts.app')

@section('title', 'チャット')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900">チャットグループ</h2>
        <a href="{{ route('chat.groups.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
            グループ作成
        </a>
    </div>

    @if($groups->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
            <p class="text-lg mb-2">参加しているグループがありません</p>
            <p class="text-sm">新しいグループを作成してチャットを始めましょう。</p>
        </div>
    @else
        <div class="bg-white rounded-lg shadow divide-y divide-gray-200">
            @foreach($groups as $group)
                <a href="{{ route('chat.groups.show', $group->id) }}"
                   class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-sm">
                            {{ mb_substr($group->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $group->name }}</p>
                            <p class="text-xs text-gray-500">{{ $group->members->count() }} メンバー</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        @if($group->unread_count > 0)
                            <span class="inline-flex items-center justify-center h-6 w-6 rounded-full bg-red-500 text-white text-xs font-bold">
                                {{ $group->unread_count > 99 ? '99+' : $group->unread_count }}
                            </span>
                        @endif
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
