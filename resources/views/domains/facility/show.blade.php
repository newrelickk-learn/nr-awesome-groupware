@extends('layouts.app')

@section('title', $facility->name)

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $facility->name }}</h2>
            @if($facility->location)
                <p class="text-sm text-gray-500">{{ $facility->location }}</p>
            @endif
        </div>
        <div class="flex gap-2">
            @if($facility->is_active)
                <a href="{{ route('facilities.reservations.create', $facility->id) }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    予約する
                </a>
            @endif
            @if(auth()->user()->is_admin)
                <a href="{{ route('facilities.edit', $facility->id) }}"
                   class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50 text-sm font-medium">
                    施設を編集
                </a>
            @endif
            <a href="{{ route('facilities.index') }}" class="text-sm text-gray-500 hover:text-gray-700 self-center ml-2">← 一覧</a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    @if($facility->description || $facility->capacity)
        <div class="bg-white shadow rounded-lg p-4 flex gap-6">
            @if($facility->capacity)
                <div><span class="text-sm text-gray-500">定員:</span> <span class="text-sm font-medium text-gray-800">{{ $facility->capacity }}名</span></div>
            @endif
            @if($facility->description)
                <div class="text-sm text-gray-600">{{ $facility->description }}</div>
            @endif
        </div>
    @endif

    {{-- 月間カレンダー --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-5 py-3 bg-indigo-50 border-b border-indigo-100 flex items-center justify-between">
            <a href="{{ route('facilities.show', ['id' => $facility->id, 'year' => $prevYear, 'month' => $prevMonth]) }}"
               class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">← 前月</a>
            <h3 class="text-base font-semibold text-indigo-800">{{ $year }}年{{ $month }}月</h3>
            <a href="{{ route('facilities.show', ['id' => $facility->id, 'year' => $nextYear, 'month' => $nextMonth]) }}"
               class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">次月 →</a>
        </div>

        <div class="p-3">
            <div class="grid grid-cols-7 text-center text-xs font-medium text-gray-500 mb-1">
                @foreach(['日','月','火','水','木','金','土'] as $i => $dayLabel)
                    <div class="py-1 {{ $i === 0 ? 'text-red-500' : ($i === 6 ? 'text-blue-500' : '') }}">{{ $dayLabel }}</div>
                @endforeach
            </div>

            <div class="grid grid-cols-7 gap-px bg-gray-200">
                {{-- 月初の空白 --}}
                @for($i = 0; $i < $firstDayOfWeek; $i++)
                    <div class="bg-gray-50 min-h-[80px]"></div>
                @endfor

                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $isToday = (now()->year === $year && now()->month === $month && now()->day === $day);
                        $dayOfWeek = ($firstDayOfWeek + $day - 1) % 7;
                    @endphp
                    <div class="bg-white min-h-[80px] p-1 {{ $isToday ? 'ring-2 ring-indigo-400 ring-inset' : '' }}">
                        <div class="text-xs font-medium mb-1
                            {{ $isToday ? 'text-indigo-600' : ($dayOfWeek === 0 ? 'text-red-500' : ($dayOfWeek === 6 ? 'text-blue-500' : 'text-gray-600')) }}">
                            {{ $day }}
                        </div>
                        @if(isset($calendarData[$day]))
                            @foreach($calendarData[$day] as $res)
                                <div class="bg-indigo-100 text-indigo-700 text-xs rounded px-1 py-0.5 mb-0.5 truncate" title="{{ $res->title }} ({{ $res->user->name }})">
                                    {{ $res->start_at->format('H:i') }} {{ $res->title }}
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endfor

                {{-- 月末の空白 --}}
                @php $lastDayOfWeek = ($firstDayOfWeek + $daysInMonth - 1) % 7; @endphp
                @for($i = $lastDayOfWeek + 1; $i < 7; $i++)
                    <div class="bg-gray-50 min-h-[80px]"></div>
                @endfor
            </div>
        </div>
    </div>

    {{-- 予約一覧 --}}
    @if($reservations->isNotEmpty())
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                <h3 class="text-sm font-semibold text-gray-700">{{ $year }}年{{ $month }}月の予約一覧</h3>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">日時</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">タイトル</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">予約者</th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($reservations as $reservation)
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-700">
                                {{ $reservation->start_at->format('m/d H:i') }} - {{ $reservation->end_at->format('H:i') }}
                            </td>
                            <td class="px-4 py-2 text-sm text-gray-800">{{ $reservation->title }}</td>
                            <td class="px-4 py-2 text-sm text-gray-600">{{ $reservation->user->name }}</td>
                            <td class="px-4 py-2 text-right">
                                @if($reservation->user_id === auth()->id() || auth()->user()->is_admin)
                                    <form method="POST" action="{{ route('facilities.reservations.destroy', $reservation->id) }}"
                                          onsubmit="return confirm('予約をキャンセルしますか？')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-red-500 hover:text-red-700">キャンセル</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
