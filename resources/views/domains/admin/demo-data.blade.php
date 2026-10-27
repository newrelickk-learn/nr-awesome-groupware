@extends('layouts.app')

@section('title', 'デモデータ生成')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-900">デモデータ生成</h2>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-800">← 管理ダッシュボードへ</a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">生成されるデモデータ</h3>
            <ul class="space-y-2 text-sm text-gray-600">
                <li class="flex items-start">
                    <span class="flex-shrink-0 h-5 w-5 text-green-500 mr-2">✓</span>
                    <span><strong>組織:</strong> 営業部、開発部、総務部</span>
                </li>
                <li class="flex items-start">
                    <span class="flex-shrink-0 h-5 w-5 text-green-500 mr-2">✓</span>
                    <span><strong>ユーザー:</strong> 管理者1名（admin@example.com）＋一般ユーザー5名（user1〜5@example.com）、パスワードは全て <code class="bg-gray-100 px-1 rounded">password</code></span>
                </li>
                <li class="flex items-start">
                    <span class="flex-shrink-0 h-5 w-5 text-green-500 mr-2">✓</span>
                    <span><strong>掲示板カテゴリ:</strong> お知らせ、一般、雑談、質問・相談</span>
                </li>
                <li class="flex items-start">
                    <span class="flex-shrink-0 h-5 w-5 text-green-500 mr-2">✓</span>
                    <span><strong>掲示板投稿:</strong> ウェルカム投稿（お知らせカテゴリ）</span>
                </li>
            </ul>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        既に同じメールアドレスのユーザーや同じ名前の組織が存在する場合は、重複して作成されません（firstOrCreate を使用しています）。
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.demo-data.generate') }}" method="POST">
            @csrf
            <button type="submit"
                    onclick="return confirm('デモデータを生成しますか？')"
                    class="w-full px-6 py-3 bg-indigo-600 text-white rounded-md font-medium hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                デモデータを生成する
            </button>
        </form>
    </div>
</div>
@endsection
