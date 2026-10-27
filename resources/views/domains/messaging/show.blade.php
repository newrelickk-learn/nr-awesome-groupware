@extends('layouts.app')

@section('title', $message->subject)

@section('content')
<div class="max-w-3xl mx-auto space-y-4">
    <!-- メッセージ詳細 -->
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-start justify-between mb-4">
            <h2 class="text-xl font-semibold text-gray-800">{{ $message->subject }}</h2>
            <form action="{{ route('messages.destroy', $message) }}" method="POST"
                  onsubmit="return confirm('このメッセージを削除しますか？')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="text-sm text-red-600 hover:text-red-800">
                    削除
                </button>
            </form>
        </div>

        <dl class="space-y-2 mb-4 pb-4 border-b border-gray-200">
            <div class="flex gap-4">
                <dt class="text-sm font-medium text-gray-500 w-16 flex-shrink-0">差出人</dt>
                <dd class="text-sm text-gray-900">{{ $message->sender->name }}</dd>
            </div>
            <div class="flex gap-4">
                <dt class="text-sm font-medium text-gray-500 w-16 flex-shrink-0">宛先</dt>
                <dd class="text-sm text-gray-900">{{ $message->recipient->name }}</dd>
            </div>
            <div class="flex gap-4">
                <dt class="text-sm font-medium text-gray-500 w-16 flex-shrink-0">日時</dt>
                <dd class="text-sm text-gray-500">{{ $message->created_at->format('Y年m月d日 H:i') }}</dd>
            </div>
        </dl>

        <div class="text-sm text-gray-800 whitespace-pre-wrap leading-relaxed">{{ $message->body }}</div>
    </div>

    <!-- 返信一覧 -->
    @if($message->replies->isNotEmpty())
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-800 mb-4">返信 ({{ $message->replies->count() }}件)</h3>
            <div class="space-y-4">
                @foreach($message->replies as $reply)
                    <div class="border-l-4 border-indigo-200 pl-4">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-sm font-medium text-gray-800">{{ $reply->sender->name }}</span>
                            <span class="text-xs text-gray-500">{{ $reply->created_at->format('Y/m/d H:i') }}</span>
                            @if(is_null($reply->read_at) && $reply->recipient_id === Auth::id())
                                <span class="bg-blue-100 text-blue-700 text-xs px-1.5 py-0.5 rounded">未読</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $reply->body }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- 返信フォーム -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-4">返信</h3>
        <form action="{{ route('messages.reply', $message) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="body" class="block text-sm font-medium text-gray-700">本文 <span class="text-red-500">*</span></label>
                <textarea name="body" id="body" rows="5"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                          required>{{ old('body') }}</textarea>
                @error('body')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    返信を送信
                </button>
            </div>
        </form>
    </div>

    <div class="flex">
        <a href="{{ route('messages.inbox') }}"
           class="text-sm text-indigo-600 hover:text-indigo-800">&larr; 受信トレイに戻る</a>
    </div>
</div>
@endsection
