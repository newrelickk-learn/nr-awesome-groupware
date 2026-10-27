@extends('layouts.app')

@section('title', '日報を書く')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold text-gray-800">日報を書く</h2>
        <a href="{{ route('daily-reports.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← 一覧へ戻る</a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('daily-reports.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">日付 <span class="text-red-500">*</span></label>
                <input type="date" name="report_date" value="{{ old('report_date', $today) }}" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('report_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">
                    今日の業務内容 <span class="text-red-500">*</span>
                </label>
                <textarea name="work_done" rows="5" required placeholder="本日実施した業務を記入してください"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('work_done') }}</textarea>
                @error('work_done') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">課題・問題点</label>
                <textarea name="issues" rows="3" placeholder="課題や問題点があれば記入してください"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('issues') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">明日の予定</label>
                <textarea name="tomorrow_plan" rows="3" placeholder="明日の予定を記入してください"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('tomorrow_plan') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('daily-reports.index') }}"
                   class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50 text-sm font-medium">
                    キャンセル
                </a>
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    提出
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
