@extends('layouts.app')

@section('title', '通知')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-800">通知一覧</h2>
        @if($notifications->whereNull('read_at')->count() > 0)
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit"
                    class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                全て既読にする
            </button>
        </form>
        @endif
    </div>

    @if($notifications->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
            <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <p>通知はありません</p>
        </div>
    @else
        <div class="space-y-2">
            @foreach($notifications as $notification)
            <div class="bg-white rounded-lg shadow overflow-hidden {{ is_null($notification->read_at) ? 'border-l-4 border-indigo-500' : '' }}">
                <div class="p-4 {{ is_null($notification->read_at) ? 'bg-indigo-50' : '' }}">
                    <div class="flex items-start justify-between">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                @if(is_null($notification->read_at))
                                    <span class="inline-block w-2 h-2 rounded-full bg-indigo-500 flex-shrink-0"></span>
                                @endif
                                <p class="text-sm font-semibold text-gray-900 {{ is_null($notification->read_at) ? '' : 'text-gray-600' }}">
                                    {{ $notification->title }}
                                </p>
                            </div>
                            @if($notification->body)
                                <p class="text-sm text-gray-600 mt-1">{{ $notification->body }}</p>
                            @endif
                            <div class="flex items-center gap-3 mt-2">
                                <span class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
                                <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-500 rounded-full">{{ $notification->type }}</span>
                                @if($notification->read_at)
                                    <span class="text-xs text-gray-400">既読</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2 ml-4 flex-shrink-0">
                            @if(is_null($notification->read_at))
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit"
                                            class="text-xs text-indigo-600 hover:text-indigo-800 underline">
                                        既読
                                    </button>
                                </form>
                            @endif
                            @if($notification->url)
                                <a href="{{ $notification->url }}"
                                   class="text-xs px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                                    開く
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <p class="text-xs text-gray-400 mt-4 text-center">最新50件を表示しています</p>
    @endif
</div>
@endsection
