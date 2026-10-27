@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <!-- 予定詳細 -->
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-start justify-between mb-4">
            <h2 class="text-xl font-semibold text-gray-800">{{ $event->title }}</h2>
            @if(Auth::id() === $event->user_id || Auth::user()->is_admin)
                <div class="flex gap-2">
                    <a href="{{ route('calendar.events.edit', $event) }}"
                       class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                        編集
                    </a>
                    <form action="{{ route('calendar.events.destroy', $event) }}" method="POST"
                          onsubmit="return confirm('この予定を削除しますか？')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm font-medium">
                            削除
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <dl class="space-y-3">
            <div class="flex gap-4">
                <dt class="text-sm font-medium text-gray-500 w-24 flex-shrink-0">日時</dt>
                <dd class="text-sm text-gray-900">
                    @if($event->all_day)
                        {{ $event->start_at->format('Y年m月d日') }} 終日
                    @else
                        {{ $event->start_at->format('Y年m月d日 H:i') }} 〜 {{ $event->end_at->format('Y年m月d日 H:i') }}
                    @endif
                </dd>
            </div>

            @if($event->location)
                <div class="flex gap-4">
                    <dt class="text-sm font-medium text-gray-500 w-24 flex-shrink-0">場所</dt>
                    <dd class="text-sm text-gray-900">{{ $event->location }}</dd>
                </div>
            @endif

            @if($event->description)
                <div class="flex gap-4">
                    <dt class="text-sm font-medium text-gray-500 w-24 flex-shrink-0">説明</dt>
                    <dd class="text-sm text-gray-900 whitespace-pre-wrap">{{ $event->description }}</dd>
                </div>
            @endif

            <div class="flex gap-4">
                <dt class="text-sm font-medium text-gray-500 w-24 flex-shrink-0">作成者</dt>
                <dd class="text-sm text-gray-900">{{ $event->user->name }}</dd>
            </div>
        </dl>
    </div>

    <!-- 参加者一覧 -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-4">参加者</h3>

        @if($event->attendees->isNotEmpty())
            <ul class="divide-y divide-gray-200">
                @foreach($event->attendees as $attendee)
                    <li class="py-3 flex items-center justify-between">
                        <span class="text-sm text-gray-900">{{ $attendee->user->name }}</span>
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $attendee->status === 'accepted' ? 'bg-green-100 text-green-700' :
                               ($attendee->status === 'declined' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ $attendee->status === 'accepted' ? '参加' : ($attendee->status === 'declined' ? '辞退' : '未回答') }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-sm text-gray-500">参加者がいません。</p>
        @endif
    </div>

    <!-- 承諾/辞退ボタン（参加者の場合） -->
    @if($myAttendee && $myAttendee->user_id !== $event->user_id)
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-800 mb-4">参加の回答</h3>
            <p class="text-sm text-gray-600 mb-4">
                現在のステータス:
                <span class="font-medium
                    {{ $myAttendee->status === 'accepted' ? 'text-green-600' :
                       ($myAttendee->status === 'declined' ? 'text-red-600' : 'text-yellow-600') }}">
                    {{ $myAttendee->status === 'accepted' ? '参加' : ($myAttendee->status === 'declined' ? '辞退' : '未回答') }}
                </span>
            </p>
            <div class="flex gap-3">
                <form action="{{ route('calendar.events.attend', $event) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="accepted">
                    <button type="submit"
                            class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-medium">
                        参加する
                    </button>
                </form>
                <form action="{{ route('calendar.events.attend', $event) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="declined">
                    <button type="submit"
                            class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm font-medium">
                        辞退する
                    </button>
                </form>
            </div>
        </div>
    @endif

    <div class="flex">
        <a href="{{ route('calendar.index') }}"
           class="text-sm text-indigo-600 hover:text-indigo-800">&larr; カレンダーに戻る</a>
    </div>
</div>
@endsection
