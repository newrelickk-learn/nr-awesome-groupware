<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ファイルダウンロード - {{ $file->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 rounded-full mb-3">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h1 class="text-xl font-bold text-gray-900">{{ $file->name }}</h1>
            <p class="text-sm text-gray-500 mt-1">
                {{ number_format($file->size / 1024, 1) }} KB
            </p>
        </div>

        @if(!empty($expired) && $expired)
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md text-sm text-center">
                このファイルの共有リンクは有効期限が切れています。
            </div>
        @else
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md text-sm mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if(!empty($hasPassword) && $hasPassword)
                <div class="mb-4">
                    <p class="text-sm text-gray-600 text-center mb-4">
                        このファイルはパスワードで保護されています。
                    </p>
                    <form method="POST" action="{{ route('share.download', $file->token) }}">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                    パスワード
                                </label>
                                <input type="password" id="password" name="password"
                                       placeholder="パスワードを入力"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            </div>
                            <button type="submit"
                                    class="w-full py-2 px-4 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
                                ダウンロード
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <form method="POST" action="{{ route('share.download', $file->token) }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-3 px-4 rounded-md bg-indigo-600 text-white font-medium hover:bg-indigo-700 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        ダウンロード
                    </button>
                </form>
            @endif

            @if($file->expires_at)
                <p class="text-xs text-gray-400 text-center mt-3">
                    有効期限: {{ $file->expires_at->format('Y年m月d日 H:i') }}
                </p>
            @endif
        @endif

        <p class="text-xs text-gray-400 text-center mt-4">
            Powered by NR Awesome Groupware
        </p>
    </div>
</body>
</html>
