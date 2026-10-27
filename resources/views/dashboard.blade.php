@extends('layouts.app')

@section('title', 'ダッシュボード')

@section('content')
<div class="mb-6">
    <h2 class="text-lg font-semibold text-gray-700">ようこそ、{{ Auth::user()->name }} さん</h2>
    <p class="text-sm text-gray-500 mt-1">{{ config('app.name') }} へようこそ。各機能はサイドバーからアクセスできます。</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">

    <a href="/calendar" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">📅</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">カレンダー</h3>
        <p class="text-xs text-gray-500 mt-1">スケジュール管理</p>
    </a>

    <a href="/messages" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">✉️</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">メッセージ</h3>
        <p class="text-xs text-gray-500 mt-1">社内メール</p>
    </a>

    <a href="/chat" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">💬</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">チャット</h3>
        <p class="text-xs text-gray-500 mt-1">リアルタイム会話</p>
    </a>

    <a href="/bulletin" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">📋</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">掲示板</h3>
        <p class="text-xs text-gray-500 mt-1">社内お知らせ</p>
    </a>

    <a href="/files" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">📁</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">ファイル管理</h3>
        <p class="text-xs text-gray-500 mt-1">ファイルの保存・管理</p>
    </a>

    <a href="/file-sharing" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">🔗</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">ファイル共有</h3>
        <p class="text-xs text-gray-500 mt-1">ファイルの共有</p>
    </a>

    <a href="/tasks" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">✅</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">タスク</h3>
        <p class="text-xs text-gray-500 mt-1">タスク管理</p>
    </a>

    <a href="/workflow/applications" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">🔄</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">ワークフロー</h3>
        <p class="text-xs text-gray-500 mt-1">申請・承認フロー</p>
    </a>

    <a href="/contacts" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">📒</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">アドレス帳</h3>
        <p class="text-xs text-gray-500 mt-1">連絡先管理</p>
    </a>

    <a href="/daily-reports" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">📝</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">日報</h3>
        <p class="text-xs text-gray-500 mt-1">日報の作成・共有</p>
    </a>

    <a href="/databases" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">🗄️</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">データベース</h3>
        <p class="text-xs text-gray-500 mt-1">カスタムデータ管理</p>
    </a>

    <a href="/visual-boards" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">🎯</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">ビジュアルボード</h3>
        <p class="text-xs text-gray-500 mt-1">カンバンボード</p>
    </a>

    <a href="/facilities" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">🏢</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">施設予約</h3>
        <p class="text-xs text-gray-500 mt-1">会議室・設備予約</p>
    </a>

    <a href="/search" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">🔍</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">全文検索</h3>
        <p class="text-xs text-gray-500 mt-1">全コンテンツ横断検索</p>
    </a>

    <a href="{{ route('users.index') }}" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">👥</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">ユーザー一覧</h3>
        <p class="text-xs text-gray-500 mt-1">メンバー管理</p>
    </a>

    <a href="{{ route('organizations.index') }}" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition-shadow group">
        <div class="text-2xl mb-2">🏗️</div>
        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600">組織一覧</h3>
        <p class="text-xs text-gray-500 mt-1">組織・部署管理</p>
    </a>

</div>
@endsection
