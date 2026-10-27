@extends('layouts.app')

@section('title', 'カレンダー')

@section('content')
<div class="space-y-4">
    <!-- ヘッダー -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('calendar.index', ['year' => $prevMonth->year, 'month' => $prevMonth->month]) }}"
               class="p-2 rounded-md hover:bg-gray-200 text-gray-600">&larr;</a>
            <h2 class="text-2xl font-bold text-gray-800">
                {{ $year }}年{{ $month }}月
            </h2>
            <a href="{{ route('calendar.index', ['year' => $nextMonth->year, 'month' => $nextMonth->month]) }}"
               class="p-2 rounded-md hover:bg-gray-200 text-gray-600">&rarr;</a>
        </div>
        <a href="{{ route('calendar.events.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
            + 予定を作成
        </a>
    </div>

    <!-- カレンダーグリッド -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <!-- 曜日ヘッダー -->
        <div class="grid grid-cols-7 bg-gray-50 border-b border-gray-200">
            @foreach(['日', '月', '火', '水', '木', '金', '土'] as $i => $dayName)
                <div class="py-2 text-center text-sm font-medium
                    {{ $i === 0 ? 'text-red-500' : ($i === 6 ? 'text-blue-500' : 'text-gray-700') }}">
                    {{ $dayName }}
                </div>
            @endforeach
        </div>

        <!-- 日付グリッド -->
        <div class="grid grid-cols-7 divide-x divide-gray-200">
            @foreach($calendarGrid as $i => $day)
                @php
                    $isToday = $day && now()->year == $year && now()->month == $month && now()->day == $day;
                    $dayOfWeek = $i % 7;
                @endphp
                <div class="min-h-24 p-2 border-b border-gray-200 {{ $isToday ? 'bg-indigo-50' : 'bg-white' }}">
                    @if($day)
                        <div class="mb-1">
                            <span class="text-sm font-medium
                                {{ $isToday ? 'bg-indigo-600 text-white rounded-full w-6 h-6 flex items-center justify-center' : ($dayOfWeek === 0 ? 'text-red-500' : ($dayOfWeek === 6 ? 'text-blue-500' : 'text-gray-700')) }}">
                                {{ $day }}
                            </span>
                        </div>

                        @if(isset($eventsByDay[$day]))
                            @php $dayEvents = $eventsByDay[$day]; @endphp
                            @foreach(array_slice($dayEvents, 0, 3) as $event)
                                <a href="{{ route('calendar.events.show', $event) }}"
                                   class="block text-xs bg-indigo-100 text-indigo-800 rounded px-1 py-0.5 mb-0.5 truncate hover:bg-indigo-200">
                                    {{ $event->title }}
                                </a>
                            @endforeach
                            @if(count($dayEvents) > 3)
                                <span class="text-xs text-gray-500">+{{ count($dayEvents) - 3 }} more</span>
                            @endif
                        @endif
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
