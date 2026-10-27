@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">全文検索</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="GET" action="{{ route('search.results') }}">
            <div class="mb-4">
                <label for="q" class="block text-sm font-medium text-gray-700 mb-2">キーワード</label>
                <div class="flex">
                    <input type="text" name="q" id="q" placeholder="検索キーワードを入力..."
                           class="flex-1 border border-gray-300 rounded-l-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           required>
                    <button type="submit"
                            class="px-6 py-2 bg-indigo-600 text-white font-medium rounded-r-md hover:bg-indigo-700">
                        検索
                    </button>
                </div>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-700 mb-2">対象ドメイン</p>
                <div class="flex flex-wrap gap-4">
                    <label class="flex items-center">
                        <input type="radio" name="domain" value="" checked class="mr-2">
                        <span class="text-sm text-gray-700">すべて</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="domain" value="bulletin" class="mr-2">
                        <span class="text-sm text-gray-700">掲示板</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="domain" value="tasks" class="mr-2">
                        <span class="text-sm text-gray-700">タスク</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="domain" value="daily_reports" class="mr-2">
                        <span class="text-sm text-gray-700">日報</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="domain" value="contacts" class="mr-2">
                        <span class="text-sm text-gray-700">連絡先</span>
                    </label>
                </div>
            </div>
        </form>
    </div>

    <div class="mt-6 text-center text-gray-500 text-sm">
        <p>掲示板・タスク・日報・連絡先を横断検索します。</p>
    </div>
</div>
@endsection
