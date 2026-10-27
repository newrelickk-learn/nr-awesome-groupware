@extends('layouts.app')

@section('title', 'システム設定')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-900">システム設定</h2>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-800">← 管理ダッシュボードへ</a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="app_name" class="block text-sm font-medium text-gray-700 mb-1">アプリケーション名</label>
                <input type="text" id="app_name" name="app_name" value="{{ old('app_name', $settings['app_name']) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('app_name') border-red-500 @enderror">
                @error('app_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="app_description" class="block text-sm font-medium text-gray-700 mb-1">アプリケーション説明</label>
                <textarea id="app_description" name="app_description" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('app_description') border-red-500 @enderror">{{ old('app_description', $settings['app_description']) }}</textarea>
                @error('app_description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end pt-4 border-t border-gray-200">
                <button type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700">
                    設定を保存する
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
