@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('visual-boards.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; 一覧へ戻る</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">新規ボード作成</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('visual-boards.store') }}">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    ボード名 <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
                @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <p class="block text-sm font-medium text-gray-700 mb-2">
                    テンプレート <span class="text-red-500">*</span>
                </p>
                <div class="space-y-3">
                    <label class="flex items-start p-3 border border-gray-300 rounded-md cursor-pointer hover:border-indigo-400 {{ old('template', 'blank') === 'blank' ? 'border-indigo-500 bg-indigo-50' : '' }}">
                        <input type="radio" name="template" value="blank"
                               {{ old('template', 'blank') === 'blank' ? 'checked' : '' }}
                               class="mt-0.5 mr-3">
                        <div>
                            <span class="font-medium text-gray-900">ブランク</span>
                            <p class="text-sm text-gray-500">空のボードから始めます</p>
                        </div>
                    </label>
                    <label class="flex items-start p-3 border border-gray-300 rounded-md cursor-pointer hover:border-indigo-400 {{ old('template') === 'kpt' ? 'border-indigo-500 bg-indigo-50' : '' }}">
                        <input type="radio" name="template" value="kpt"
                               {{ old('template') === 'kpt' ? 'checked' : '' }}
                               class="mt-0.5 mr-3">
                        <div>
                            <span class="font-medium text-gray-900">KPT</span>
                            <p class="text-sm text-gray-500">Keep / Problem / Try の3つのエリアで振り返り</p>
                        </div>
                    </label>
                    <label class="flex items-start p-3 border border-gray-300 rounded-md cursor-pointer hover:border-indigo-400 {{ old('template') === 'brainstorm' ? 'border-indigo-500 bg-indigo-50' : '' }}">
                        <input type="radio" name="template" value="brainstorm"
                               {{ old('template') === 'brainstorm' ? 'checked' : '' }}
                               class="mt-0.5 mr-3">
                        <div>
                            <span class="font-medium text-gray-900">ブレインストーム</span>
                            <p class="text-sm text-gray-500">中心テーマとアイデアを放射状に配置</p>
                        </div>
                    </label>
                    <label class="flex items-start p-3 border border-gray-300 rounded-md cursor-pointer hover:border-indigo-400 {{ old('template') === 'roadmap' ? 'border-indigo-500 bg-indigo-50' : '' }}">
                        <input type="radio" name="template" value="roadmap"
                               {{ old('template') === 'roadmap' ? 'checked' : '' }}
                               class="mt-0.5 mr-3">
                        <div>
                            <span class="font-medium text-gray-900">ロードマップ</span>
                            <p class="text-sm text-gray-500">現状・マイルストーン・目標を時系列で配置</p>
                        </div>
                    </label>
                </div>
                @error('template')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('visual-boards.index') }}"
                   class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50">
                    キャンセル
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                    作成する
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
