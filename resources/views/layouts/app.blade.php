<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-800 text-white flex flex-col flex-shrink-0">
            <!-- Logo -->
            <div class="flex items-center h-16 px-6 bg-indigo-900">
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-white">
                    {{ config('app.name') }}
                </a>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto py-4 px-3">
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->routeIs('dashboard') ? 'bg-indigo-700 font-semibold' : '' }}">
                            ダッシュボード
                        </a>
                    </li>
                    <li>
                        <a href="/calendar"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('calendar*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            カレンダー
                        </a>
                    </li>
                    <li>
                        <a href="/messages"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('messages*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            メッセージ
                        </a>
                    </li>
                    <li>
                        <a href="/chat"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('chat*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            チャット
                        </a>
                    </li>
                    <li>
                        <a href="/bulletin"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('bulletin*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            掲示板
                        </a>
                    </li>
                    <li>
                        <a href="/files"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('files*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            ファイル管理
                        </a>
                    </li>
                    <li>
                        <a href="/file-sharing"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('file-sharing*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            ファイル共有
                        </a>
                    </li>
                    <li>
                        <a href="/tasks"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('tasks*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            タスク
                        </a>
                    </li>
                    <li>
                        <a href="/workflow/applications"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('workflow*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            ワークフロー
                        </a>
                    </li>
                    <li>
                        <a href="/contacts"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('contacts*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            アドレス帳
                        </a>
                    </li>
                    <li>
                        <a href="/daily-reports"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('daily-reports*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            日報
                        </a>
                    </li>
                    <li>
                        <a href="/databases"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('databases*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            データベース
                        </a>
                    </li>
                    <li>
                        <a href="/visual-boards"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('visual-boards*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            ビジュアルボード
                        </a>
                    </li>
                    <li>
                        <a href="/facilities"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('facilities*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            施設予約
                        </a>
                    </li>
                    <li>
                        <a href="/search"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('search*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            全文検索
                        </a>
                    </li>
                    <li>
                        <a href="/notifications"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('notifications*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            通知
                        </a>
                    </li>

                    <li class="pt-3 pb-1">
                        <span class="px-3 text-xs font-semibold text-indigo-300 uppercase tracking-wider">組織管理</span>
                    </li>
                    <li>
                        <a href="{{ route('users.index') }}"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->routeIs('users.*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            ユーザー一覧
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('organizations.index') }}"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->routeIs('organizations.*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            組織一覧
                        </a>
                    </li>

                    @if(Auth::check() && Auth::user()->is_admin)
                    <li class="pt-3 pb-1">
                        <span class="px-3 text-xs font-semibold text-indigo-300 uppercase tracking-wider">管理</span>
                    </li>
                    <li>
                        <a href="/admin"
                           class="flex items-center px-3 py-2 text-sm rounded-md hover:bg-indigo-700 {{ request()->is('admin*') ? 'bg-indigo-700 font-semibold' : '' }}">
                            管理パネル
                        </a>
                    </li>
                    @endif
                </ul>
            </nav>

            <!-- User info & Logout -->
            @auth
            <div class="flex-shrink-0 border-t border-indigo-700 p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        @if(Auth::user()->avatar)
                            <img class="h-8 w-8 rounded-full object-cover" src="{{ Storage::url(Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}">
                        @else
                            <div class="h-8 w-8 rounded-full bg-indigo-600 flex items-center justify-center text-sm font-medium">
                                {{ mb_substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div class="ml-3 flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-indigo-300 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <div class="mt-3 space-y-1">
                    <a href="{{ route('users.profile', Auth::user()) }}"
                       class="block text-xs text-indigo-300 hover:text-white px-1 py-1">
                        個人情報
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left text-xs text-indigo-300 hover:text-white px-1 py-1">
                            ログアウト
                        </button>
                    </form>
                </div>
            </div>
            @endauth
        </aside>

        <!-- Main content area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top bar -->
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6">
                <div>
                    @hasSection('title')
                        <h1 class="text-xl font-semibold text-gray-800">@yield('title')</h1>
                    @else
                        <h1 class="text-xl font-semibold text-gray-800">{{ config('app.name') }}</h1>
                    @endif
                </div>
                <div class="flex items-center gap-4">
                    <x-notification-bell />
                </div>
            </header>

            <!-- Flash messages -->
            <div class="px-6 pt-4">
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md text-sm mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md text-sm mb-4">
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            <!-- Page content -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
