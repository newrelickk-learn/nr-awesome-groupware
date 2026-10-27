@extends('layouts.app')

@section('title', 'ファイル共有')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">ファイル共有</h2>
        <a href="{{ route('file-sharing.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
            + ファイルをアップロード
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    @if($files->isEmpty())
        <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
            共有ファイルがありません。「ファイルをアップロード」から共有できます。
        </div>
    @else
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ファイル名</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">サイズ</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">状態</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DL数</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">共有リンク</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($files as $file)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <a href="{{ route('file-sharing.show', $file->id) }}"
                                   class="text-sm font-medium text-indigo-600 hover:underline">
                                    {{ $file->name }}
                                </a>
                                <p class="text-xs text-gray-400">{{ $file->created_at->format('Y/m/d H:i') }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ number_format($file->size / 1024, 1) }} KB
                            </td>
                            <td class="px-4 py-3">
                                @if($file->isExpired())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-700">
                                        期限切れ
                                    </span>
                                @elseif($file->is_public)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">
                                        公開
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-700">
                                        限定公開
                                    </span>
                                @endif
                                @if($file->password)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600 ml-1">
                                        PW
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $file->download_count }}</td>
                            <td class="px-4 py-3">
                                @php $shareUrl = route('share.show', $file->token); @endphp
                                <div class="flex items-center gap-2">
                                    <input type="text" value="{{ $shareUrl }}"
                                           class="text-xs border border-gray-200 rounded px-2 py-1 w-40 bg-gray-50"
                                           readonly
                                           id="url-{{ $file->id }}">
                                    <button onclick="copyUrl('url-{{ $file->id }}')"
                                            class="text-xs text-indigo-600 hover:underline whitespace-nowrap">
                                        コピー
                                    </button>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('file-sharing.destroy', $file->id) }}"
                                      onsubmit="return confirm('このファイルを削除しますか？')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs text-red-500 hover:text-red-700">削除</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>
            {{ $files->links() }}
        </div>
    @endif
</div>

<script>
function copyUrl(inputId) {
    const input = document.getElementById(inputId);
    input.select();
    document.execCommand('copy');
    alert('URLをコピーしました');
}
</script>
@endsection
