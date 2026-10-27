@extends('layouts.app')

@section('title', '日報を編集')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold text-gray-800">日報を編集</h2>
        <a href="{{ route('daily-reports.show', $report->id) }}" class="text-sm text-gray-500 hover:text-gray-700">← 詳細へ戻る</a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('daily-reports.update', $report->id) }}" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">日付 <span class="text-red-500">*</span></label>
                <input type="date" name="report_date" value="{{ old('report_date', $report->report_date->toDateString()) }}" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('report_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">
                    今日の業務内容 <span class="text-red-500">*</span>
                </label>
                <textarea name="work_done" rows="5" required
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('work_done', $report->work_done) }}</textarea>
                @error('work_done') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">課題・問題点</label>
                <textarea name="issues" rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('issues', $report->issues) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">明日の予定</label>
                <textarea name="tomorrow_plan" rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('tomorrow_plan', $report->tomorrow_plan) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('daily-reports.show', $report->id) }}"
                   class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50 text-sm font-medium">
                    キャンセル
                </a>
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    更新
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
