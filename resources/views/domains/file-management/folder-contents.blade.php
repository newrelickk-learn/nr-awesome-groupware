@extends('layouts.app')

@section('title', $currentFolder->name)

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- ヘッダー -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900">{{ $currentFolder->name }}</h2>
        <div class="flex gap-3">
            <a href="{{ route('files.folders.create', ['parent_id' => $currentFolder->id]) }}"
               class="bg-white text-gray-700 border border-gray-300 px-4 py-2 rounded-md hover:bg-gray-50 text-sm font-medium">
                サブフォルダ作成
            </a>
        </div>
    </div>

    <!-- パンくずリスト -->
    <nav class="flex mb-4" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm text-gray-500">
            <li>
                <a href="{{ route('files.index') }}" class="hover:text-gray-700">ルート</a>
            </li>
            @foreach($breadcrumbs as $crumb)
            <li class="flex items-center">
                <svg class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                @if($crumb->id === $currentFolder->id)
                    <span class="font-medium text-gray-900">{{ $crumb->name }}</span>
                @else
                    <a href="{{ route('files.folders.show', $crumb->id) }}" class="hover:text-gray-700">{{ $crumb->name }}</a>
                @endif
            </li>
            @endforeach
        </ol>
    </nav>

    <!-- アップロードフォーム -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-sm font-medium text-gray-700 mb-3">ファイルをアップロード</h3>
        <form method="POST" action="{{ route('files.upload') }}" enctype="multipart/form-data" class="flex gap-3 items-center">
            @csrf
            <input type="hidden" name="folder_id" value="{{ $currentFolder->id }}">
            <input type="file" name="file" required
                   class="block flex-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium whitespace-nowrap">
                アップロード
            </button>
        </form>
    </div>

    <!-- サブフォルダ一覧 -->
    @if($folders->isNotEmpty())
    <div class="mb-6">
        <h3 class="text-sm font-medium text-gray-500 mb-3">サブフォルダ</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach($folders as $folder)
            <a href="{{ route('files.folders.show', $folder->id) }}"
               class="bg-white rounded-lg shadow p-4 flex flex-col items-center gap-2 hover:shadow-md transition-shadow">
                <svg class="h-10 w-10 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4l2 2h4a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                </svg>
                <span class="text-sm font-medium text-gray-700 text-center break-all">{{ $folder->name }}</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ファイル一覧 -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ファイル名</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">サイズ</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">アップロード者</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">日時</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($files as $file)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span class="text-sm text-gray-900">{{ $file->original_name }}</span>
                            <span class="text-xs text-gray-400">v{{ $file->version }}</span>
                            @if($file->versions->count() > 0)
                                <span class="text-xs bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded">{{ $file->versions->count() }} バージョン</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ number_format($file->size / 1024, 1) }} KB</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $file->user->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $file->created_at->format('Y/m/d H:i') }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('files.download', $file->id) }}"
                               class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">ダウンロード</a>
                            <form method="POST" action="{{ route('files.version', $file->id) }}" enctype="multipart/form-data" class="inline">
                                @csrf
                                <label class="cursor-pointer text-green-600 hover:text-green-800 text-sm font-medium">
                                    更新
                                    <input type="file" name="file" class="hidden" onchange="this.form.submit()">
                                </label>
                            </form>
                            @if(auth()->id() === $file->user_id || auth()->user()->is_admin)
                            <form method="POST" action="{{ route('files.destroy', $file->id) }}" class="inline" onsubmit="return confirm('削除しますか？')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">削除</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 text-sm">
                        ファイルがありません
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
