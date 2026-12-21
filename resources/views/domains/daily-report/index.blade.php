@extends('layouts.app')

@section('title', '日報')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">日報</h2>
        <a href="{{ route('daily-reports.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
            + 日報を書く
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    {{-- 月フィルタ --}}
    <div class="bg-white shadow rounded-lg p-4">
        <form method="GET" action="{{ route('daily-reports.index') }}" class="flex items-center gap-3">
            @if($members->isNotEmpty())
                <label class="text-sm font-medium text-gray-700">メンバー:</label>
                <select name="user_id" class="rounded-md border-gray-300 shadow-sm text-sm">
                    <option value="{{ auth()->id() }}">自分</option>
                    @foreach($members as $m)
                        <option value="{{ $m->id }}" {{ $targetUserId === $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            @endif
            <label class="text-sm font-medium text-gray-700">月:</label>
            <input type="month" name="month" value="{{ $month }}"
                   class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            <button type="submit"
                    class="bg-indigo-600 text-white px-3 py-1.5 rounded-md hover:bg-indigo-700 text-sm font-medium">
                表示
            </button>
        </form>
    </div>

    {{-- 日報一覧 --}}
    @if($reports->isEmpty())
        <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
            {{ $month }} の日報はまだありません。
        </div>
    @else
        <div class="space-y-3">
            @foreach($reports as $report)
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-5 py-3 flex items-center justify-between border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-semibold text-indigo-700">
                                {{ $report->report_date->format('Y年m月d日') }}
                                ({{ ['日','月','火','水','木','金','土'][$report->report_date->dayOfWeek] }})
                            </span>
                            <span class="text-sm text-gray-500">{{ $report->user->name }}</span>
                        </div>
                        <a href="{{ route('daily-reports.show', $report->id) }}"
                           class="text-sm text-indigo-600 hover:underline">詳細 →</a>
                    </div>
                    <div class="px-5 py-3">
                        <p class="text-sm text-gray-700 line-clamp-2">{{ $report->work_done }}</p>
                    </div>
                    @if($report->comments->count())
                        <div class="px-5 pb-3">
                            <span class="text-xs text-gray-400">コメント {{ $report->comments->count() }}件</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
