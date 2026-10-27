@extends('layouts.app')

@section('title', $file->name . ' - ファイル共有')

@section('content')
<div class="max-w-xl mx-auto space-y-4">
    <div>
        <a href="{{ route('file-sharing.index') }}"
           class="text-sm text-indigo-600 hover:underline">&larr; ファイル共有一覧</a>
        <h2 class="text-2xl font-bold text-gray-800 mt-1">共有ファイル詳細</h2>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-6 space-y-5">
        <!-- ファイル情報 -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900">{{ $file->name }}</h3>
            <p class="text-sm text-gray-500 mt-0.5">
                {{ number_format($file->size / 1024, 1) }} KB ·
                アップロード日時: {{ $file->created_at->format('Y年m月d日 H:i') }}
            </p>
        </div>

        <hr class="border-gray-100">

        <!-- 設定情報 -->
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500 text-xs mb-1">公開設定</p>
                @if($file->is_public)
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">
                        公開
                    </span>
                @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-700">
                        限定公開
                    </span>
                @endif
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-1">パスワード保護</p>
                <span class="text-gray-800">{{ $file->password ? '設定あり' : 'なし' }}</span>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-1">有効期限</p>
                <span class="text-gray-800">
                    @if($file->expires_at)
                        @if($file->isExpired())
                            <span class="text-red-600">{{ $file->expires_at->format('Y/m/d H:i') }}（期限切れ）</span>
                        @else
                            {{ $file->expires_at->format('Y/m/d H:i') }}
                        @endif
                    @else
                        無期限
                    @endif
                </span>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-1">ダウンロード数</p>
                <span class="text-gray-800">{{ $file->download_count }} 回</span>
            </div>
        </div>

        <hr class="border-gray-100">

        <!-- 共有URL -->
        <div>
            <p class="text-sm font-medium text-gray-700 mb-2">共有リンク</p>
            <div class="flex items-center gap-2">
                <input type="text" id="share-url" value="{{ $shareUrl }}"
                       class="flex-1 rounded-md border-gray-300 bg-gray-50 text-sm px-3 py-2"
                       readonly>
                <button onclick="copyShareUrl()"
                        class="px-3 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 whitespace-nowrap">
                    URLをコピー
                </button>
            </div>
            <p class="text-xs text-gray-400 mt-1">このURLを共有するとファイルをダウンロードできます</p>
        </div>

        <!-- 削除 -->
        <div class="flex justify-end pt-2">
            <form method="POST" action="{{ route('file-sharing.destroy', $file->id) }}"
                  onsubmit="return confirm('このファイルを削除しますか？削除すると元に戻せません。')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-4 py-2 rounded-md border border-red-300 text-red-600 text-sm hover:bg-red-50">
                    ファイルを削除
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function copyShareUrl() {
    const input = document.getElementById('share-url');
    input.select();
    document.execCommand('copy');
    alert('URLをコピーしました');
}
</script>
@endsection
