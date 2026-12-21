@extends('layouts.app')

@section('title', '日報詳細')

@section('content')
<div class="max-w-2xl space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">
            {{ $report->report_date->format('Y年m月d日') }} の日報
        </h2>
        <a href="{{ route('daily-reports.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← 一覧へ戻る</a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-indigo-50 border-b border-indigo-100 flex items-center justify-between">
            <div>
                <p class="text-sm text-indigo-600 font-medium">{{ $report->user->name }}</p>
                <p class="text-xs text-gray-500">{{ $report->report_date->format('Y年m月d日 (') }}{{ ['日','月','火','水','木','金','土'][$report->report_date->dayOfWeek] }})</p>
            </div>
            @if($report->user_id === auth()->id())
                <div class="flex gap-2">
                    <a href="{{ route('daily-reports.edit', $report->id) }}"
                       class="bg-white border border-gray-300 text-gray-700 px-3 py-1.5 rounded-md hover:bg-gray-50 text-sm font-medium">
                        編集
                    </a>
                    <form method="POST" action="{{ route('daily-reports.destroy', $report->id) }}"
                          onsubmit="return confirm('削除しますか？')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="bg-red-600 text-white px-3 py-1.5 rounded-md hover:bg-red-700 text-sm font-medium">
                            削除
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="divide-y divide-gray-100">
            <div class="px-6 py-4">
                <h3 class="text-sm font-semibold text-gray-500 mb-2">今日の業務内容</h3>
                <p class="text-sm text-gray-800 whitespace-pre-line">{{ $report->work_done }}</p>
            </div>
            @if($report->issues)
                <div class="px-6 py-4">
                    <h3 class="text-sm font-semibold text-gray-500 mb-2">課題・問題点</h3>
                    <p class="text-sm text-gray-800 whitespace-pre-line">{{ $report->issues }}</p>
                </div>
            @endif
            @if($report->tomorrow_plan)
                <div class="px-6 py-4">
                    <h3 class="text-sm font-semibold text-gray-500 mb-2">明日の予定</h3>
                    <p class="text-sm text-gray-800 whitespace-pre-line">{{ $report->tomorrow_plan }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- コメント一覧 --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-3 border-b border-gray-100 bg-gray-50">
            <h3 class="text-sm font-semibold text-gray-700">コメント ({{ $report->comments->count() }})</h3>
        </div>
        @forelse($report->comments as $comment)
            <div class="px-6 py-3 border-b border-gray-100 last:border-0">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-sm font-medium text-gray-700">{{ $comment->user->name }}</span>
                    <span class="text-xs text-gray-400">{{ $comment->created_at->format('Y/m/d H:i') }}</span>
                </div>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $comment->body }}</p>
            </div>
        @empty
            <div class="px-6 py-4 text-sm text-gray-400 text-center">まだコメントはありません。</div>
        @endforelse

        @if(auth()->user()->isLeaderOf($report->user))
        {{-- コメント投稿フォーム --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            <form method="POST" action="{{ route('daily-reports.comments.store', $report->id) }}" class="space-y-3">
                @csrf
                <textarea name="body" rows="3" required placeholder="コメントを入力..."
                          class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('body') }}</textarea>
                @error('body') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                <div class="flex justify-end">
                    <button type="submit"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                        コメントを投稿
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
