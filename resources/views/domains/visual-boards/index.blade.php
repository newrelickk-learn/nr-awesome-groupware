@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">ビジュアルボード</h1>
        <a href="{{ route('visual-boards.create') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
            + 新規作成
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
    </div>
    @endif

    @php
    $templateLabels = [
        'blank' => 'ブランク',
        'kpt' => 'KPT',
        'brainstorm' => 'ブレインストーム',
        'roadmap' => 'ロードマップ',
    ];
    $templateColors = [
        'blank' => 'bg-gray-100 text-gray-600',
        'kpt' => 'bg-blue-100 text-blue-700',
        'brainstorm' => 'bg-yellow-100 text-yellow-700',
        'roadmap' => 'bg-green-100 text-green-700',
    ];
    @endphp

    @if($boards->isEmpty())
    <div class="text-center py-12 bg-white rounded-lg shadow">
        <p class="text-gray-500">ボードがまだありません。</p>
        <a href="{{ route('visual-boards.create') }}" class="mt-4 inline-block text-indigo-600 hover:underline">
            最初のボードを作成する
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($boards as $board)
        <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">
                        <a href="{{ route('visual-boards.show', $board->id) }}" class="hover:text-indigo-600">
                            {{ $board->name }}
                        </a>
                    </h2>
                    <span class="ml-2 px-2 py-0.5 text-xs rounded {{ $templateColors[$board->template] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ $templateLabels[$board->template] ?? $board->template }}
                    </span>
                </div>
                <div class="mt-3 flex items-center text-xs text-gray-500">
                    <span>作成者: {{ $board->user->name ?? '-' }}</span>
                    <span class="mx-2">|</span>
                    <span>{{ $board->created_at->format('Y/m/d') }}</span>
                </div>
            </div>
            <div class="px-6 py-3 bg-gray-50 rounded-b-lg flex justify-end space-x-2">
                <a href="{{ route('visual-boards.show', $board->id) }}"
                   class="text-sm text-indigo-600 hover:underline">開く</a>
                @if(auth()->id() === $board->user_id || auth()->user()->is_admin)
                <form method="POST" action="{{ route('visual-boards.destroy', $board->id) }}"
                      onsubmit="return confirm('このボードを削除しますか？')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 hover:underline">削除</button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
