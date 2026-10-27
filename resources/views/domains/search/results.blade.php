@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-4">全文検索</h1>

    <!-- 検索フォーム -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('search.results') }}">
            <div class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-0">
                    <input type="text" name="q" value="{{ $query }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="検索キーワード">
                </div>
                <div class="flex flex-wrap gap-3 items-center">
                    <label class="flex items-center text-sm">
                        <input type="radio" name="domain" value="" {{ !$domain ? 'checked' : '' }} class="mr-1"> すべて
                    </label>
                    <label class="flex items-center text-sm">
                        <input type="radio" name="domain" value="bulletin" {{ $domain === 'bulletin' ? 'checked' : '' }} class="mr-1"> 掲示板
                    </label>
                    <label class="flex items-center text-sm">
                        <input type="radio" name="domain" value="tasks" {{ $domain === 'tasks' ? 'checked' : '' }} class="mr-1"> タスク
                    </label>
                    <label class="flex items-center text-sm">
                        <input type="radio" name="domain" value="daily_reports" {{ $domain === 'daily_reports' ? 'checked' : '' }} class="mr-1"> 日報
                    </label>
                    <label class="flex items-center text-sm">
                        <input type="radio" name="domain" value="contacts" {{ $domain === 'contacts' ? 'checked' : '' }} class="mr-1"> 連絡先
                    </label>
                </div>
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                    再検索
                </button>
            </div>
        </form>
    </div>

    <!-- 検索結果 -->
    <div class="mb-4">
        <p class="text-sm text-gray-600">
            「<strong>{!! $query !!}</strong>」の検索結果: {{ count($results) }} 件
        </p>
    </div>

    @if(empty($results))
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <p class="text-gray-500">検索結果が見つかりませんでした。</p>
        <a href="{{ route('search.index') }}" class="mt-2 inline-block text-indigo-600 hover:underline text-sm">
            検索画面に戻る
        </a>
    </div>
    @else
    @php
    $domainLabels = [
        'bulletin' => '掲示板投稿',
        'tasks' => 'タスク',
        'daily_reports' => '日報',
        'contacts' => '連絡先',
    ];
    $domainColors = [
        'bulletin' => 'bg-blue-100 text-blue-700',
        'tasks' => 'bg-green-100 text-green-700',
        'daily_reports' => 'bg-yellow-100 text-yellow-700',
        'contacts' => 'bg-purple-100 text-purple-700',
    ];
    @endphp

    @foreach($grouped as $domainKey => $items)
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
            <span class="inline-block px-2 py-0.5 rounded text-sm {{ $domainColors[$domainKey] ?? 'bg-gray-100 text-gray-700' }} mr-2">
                {{ $domainLabels[$domainKey] ?? $domainKey }}
            </span>
            <span class="text-sm text-gray-500">{{ count($items) }} 件</span>
        </h2>
        <div class="space-y-3">
            @foreach($items as $result)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between">
                    <div class="flex-1 min-w-0">
                        <a href="{{ $result['url'] }}"
                           class="text-base font-medium text-indigo-600 hover:underline">
                            {{ $result['title'] }}
                        </a>
                        @if($result['excerpt'])
                        <p class="mt-1 text-sm text-gray-600 truncate">{{ $result['excerpt'] }}</p>
                        @endif
                    </div>
                    <span class="ml-3 flex-shrink-0 text-xs text-gray-400">{{ $result['type'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
    @endif
</div>
@endsection
