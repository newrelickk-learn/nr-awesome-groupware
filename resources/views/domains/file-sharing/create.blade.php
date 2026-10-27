@extends('layouts.app')

@section('title', 'ファイルをアップロード - ファイル共有')

@section('content')
<div class="max-w-xl mx-auto space-y-4">
    <div>
        <a href="{{ route('file-sharing.index') }}"
           class="text-sm text-indigo-600 hover:underline">&larr; ファイル共有一覧</a>
        <h2 class="text-2xl font-bold text-gray-800 mt-1">ファイルをアップロード</h2>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('file-sharing.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="space-y-5">
                <!-- ファイル選択 -->
                <div>
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-1">
                        ファイル <span class="text-red-500">*</span>
                    </label>
                    <input type="file" id="file" name="file"
                           class="w-full text-sm text-gray-600
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-md file:border-0
                                  file:text-sm file:font-medium
                                  file:bg-indigo-50 file:text-indigo-700
                                  hover:file:bg-indigo-100
                                  @error('file') border border-red-500 rounded @enderror">
                    <p class="mt-1 text-xs text-gray-400">最大 100MB</p>
                    @error('file')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 公開設定 -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">公開設定</label>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="is_public" value="1"
                                   {{ old('is_public', '1') == '1' ? 'checked' : '' }}
                                   class="text-indigo-600">
                            <span class="text-sm text-gray-700">公開（誰でもアクセス可能）</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="is_public" value="0"
                                   {{ old('is_public') == '0' ? 'checked' : '' }}
                                   class="text-indigo-600">
                            <span class="text-sm text-gray-700">限定公開（リンクを知っている人のみ）</span>
                        </label>
                    </div>
                </div>

                <!-- パスワード -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        パスワード（任意）
                    </label>
                    <input type="password" id="password" name="password"
                           placeholder="設定する場合は入力"
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm
                                  @error('password') border-red-500 @enderror">
                    <p class="mt-1 text-xs text-gray-400">ダウンロード時にパスワードの入力を求めます</p>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 有効期限 -->
                <div>
                    <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-1">
                        有効期限（任意）
                    </label>
                    <input type="datetime-local" id="expires_at" name="expires_at"
                           value="{{ old('expires_at') }}"
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm
                                  @error('expires_at') border-red-500 @enderror">
                    <p class="mt-1 text-xs text-gray-400">設定しない場合は無期限</p>
                    @error('expires_at')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('file-sharing.index') }}"
                       class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">
                        キャンセル
                    </a>
                    <button type="submit"
                            class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
                        アップロード
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
