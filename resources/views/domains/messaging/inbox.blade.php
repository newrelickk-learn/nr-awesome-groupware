@extends('layouts.app')

@section('title', '受信トレイ')

@section('content')
<div class="space-y-4">
    <!-- ヘッダー -->
    <div class="flex items-center justify-between">
        <div class="flex gap-4">
            <span class="text-sm font-semibold text-indigo-700 border-b-2 border-indigo-600 pb-1">受信トレイ</span>
            <a href="{{ route('messages.sent') }}" class="text-sm text-gray-500 hover:text-gray-700 pb-1">送信済み</a>
        </div>
        <a href="{{ route('messages.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
            + 新規作成
        </a>
    </div>

    <!-- メッセージ一覧 -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        @if($messages->isEmpty())
            <div class="p-8 text-center text-gray-500 text-sm">
                受信メッセージはありません。
            </div>
        @else
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">差出人</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">件名</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">受信日時</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">状態</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($messages as $message)
                        <tr class="{{ is_null($message->read_at) ? 'bg-blue-50' : '' }} hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm
                                {{ is_null($message->read_at) ? 'font-semibold text-gray-900' : 'text-gray-700' }}">
                                {{ $message->sender->name }}
                            </td>
                            <td class="px-6 py-4 text-sm
                                {{ is_null($message->read_at) ? 'font-semibold text-gray-900' : 'text-gray-700' }}">
                                <a href="{{ route('messages.show', $message) }}" class="hover:text-indigo-600">
                                    {{ $message->subject }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $message->created_at->format('Y/m/d H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if(is_null($message->read_at))
                                    <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">未読</span>
                                @else
                                    <span class="text-gray-400 text-xs">既読</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- ページネーション -->
            @if($messages->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $messages->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
