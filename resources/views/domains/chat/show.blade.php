@extends('layouts.app')

@section('title', $group->name)

@section('content')
<div class="flex flex-col h-full" style="height: calc(100vh - 12rem);"
     x-data="chatApp({{ $group->id }}, '{{ Auth::id() }}')"
     x-init="init()">

    <!-- ヘッダー -->
    <div class="bg-white rounded-t-lg shadow px-6 py-4 flex items-center justify-between border-b border-gray-200">
        <div class="flex items-center gap-3">
            <a href="{{ route('chat.index') }}" class="text-gray-400 hover:text-gray-600">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-sm">
                {{ mb_substr($group->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-lg font-semibold text-gray-900">{{ $group->name }}</h2>
                <p class="text-xs text-gray-500">{{ $members->count() }} メンバー</p>
            </div>
        </div>
    </div>

    <!-- メッセージエリア -->
    <div class="flex-1 overflow-y-auto bg-gray-50 px-6 py-4 space-y-3" id="messages-container" x-ref="container">
        @foreach($messages as $message)
        <div class="flex {{ $message->user_id === Auth::id() ? 'justify-end' : 'justify-start' }}" id="msg-{{ $message->id }}">
            <div class="max-w-xs lg:max-w-md {{ $message->user_id === Auth::id() ? 'items-end' : 'items-start' }} flex flex-col gap-1">
                @if($message->user_id !== Auth::id())
                    <span class="text-xs text-gray-500 px-1">{{ $message->user->name }}</span>
                @endif
                <div class="rounded-lg px-4 py-2 {{ $message->user_id === Auth::id() ? 'bg-indigo-600 text-white' : 'bg-white text-gray-800 shadow' }}">
                    @if($message->body)
                        <p class="text-sm whitespace-pre-wrap">{{ $message->body }}</p>
                    @endif
                    @if($message->file_name)
                        <a href="{{ route('chat.files.download', $message->id) }}"
                           class="flex items-center gap-2 text-sm {{ $message->user_id === Auth::id() ? 'text-indigo-100 hover:text-white' : 'text-indigo-600 hover:text-indigo-800' }} mt-1">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                            </svg>
                            {{ $message->file_name }}
                        </a>
                    @endif
                </div>
                <span class="text-xs text-gray-400 px-1">{{ $message->created_at->format('H:i') }}</span>
            </div>
        </div>
        @endforeach

        <!-- Alpine.js で動的追加されるメッセージ -->
        <template x-for="msg in newMessages" :key="msg.id">
            <div :class="msg.is_mine ? 'flex justify-end' : 'flex justify-start'" :id="'msg-' + msg.id">
                <div :class="msg.is_mine ? 'items-end' : 'items-start'" class="max-w-xs lg:max-w-md flex flex-col gap-1">
                    <span x-show="!msg.is_mine" class="text-xs text-gray-500 px-1" x-text="msg.user_name"></span>
                    <div :class="msg.is_mine ? 'bg-indigo-600 text-white' : 'bg-white text-gray-800 shadow'" class="rounded-lg px-4 py-2">
                        <p x-show="msg.body" class="text-sm whitespace-pre-wrap" x-text="msg.body"></p>
                        <a x-show="msg.file_name" :href="msg.file_url"
                           :class="msg.is_mine ? 'text-indigo-100 hover:text-white' : 'text-indigo-600 hover:text-indigo-800'"
                           class="flex items-center gap-2 text-sm mt-1">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                            </svg>
                            <span x-text="msg.file_name"></span>
                        </a>
                    </div>
                    <div class="flex items-center gap-2 px-1">
                        <span class="text-xs text-gray-400" x-text="msg.created_at_human"></span>
                        <span x-show="msg.is_mine && msg.read_count > 1" class="text-xs text-gray-400" x-text="'既読 ' + (msg.read_count - 1)"></span>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- メッセージ送信フォーム -->
    <div class="bg-white rounded-b-lg shadow px-6 py-4 border-t border-gray-200">
        <form method="POST" action="{{ route('chat.groups.messages.store', $group->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="flex gap-3 items-end">
                <div class="flex-1">
                    <textarea name="body" rows="2"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm resize-none"
                              placeholder="メッセージを入力..."></textarea>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="cursor-pointer text-gray-400 hover:text-gray-600" title="ファイルを添付">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                        </svg>
                        <input type="file" name="file" class="hidden" id="file-input"
                               onchange="document.getElementById('file-label').textContent = this.files[0]?.name || ''">
                    </label>
                    <button type="submit"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                        送信
                    </button>
                </div>
            </div>
            <p id="file-label" class="text-xs text-gray-500 mt-1"></p>
        </form>
    </div>
</div>

<script>
function chatApp(groupId, userId) {
    return {
        groupId: groupId,
        userId: parseInt(userId),
        newMessages: [],
        lastTimestamp: null,
        pollingInterval: null,

        init() {
            // 初期の最新メッセージのタイムスタンプを設定
            const lastMsg = document.querySelector('[id^="msg-"]');
            const allMsgs = document.querySelectorAll('[id^="msg-"]');
            if (allMsgs.length > 0) {
                // サーバー時刻を使用
                this.lastTimestamp = new Date().toISOString();
            } else {
                this.lastTimestamp = new Date().toISOString();
            }

            // 最下部にスクロール
            this.scrollToBottom();

            // 5秒ごとにポーリング
            this.pollingInterval = setInterval(() => {
                this.fetchNewMessages();
            }, 5000);
        },

        async fetchNewMessages() {
            try {
                const url = `/chat/groups/${this.groupId}/messages?since=${encodeURIComponent(this.lastTimestamp)}`;
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                });

                if (!response.ok) return;

                const data = await response.json();

                if (data.messages && data.messages.length > 0) {
                    // 既存のメッセージIDを収集
                    const existingIds = new Set();
                    document.querySelectorAll('[id^="msg-"]').forEach(el => {
                        existingIds.add(parseInt(el.id.replace('msg-', '')));
                    });
                    this.newMessages.forEach(m => existingIds.add(m.id));

                    const newOnes = data.messages.filter(m => !existingIds.has(m.id));
                    if (newOnes.length > 0) {
                        this.newMessages.push(...newOnes);
                        this.$nextTick(() => this.scrollToBottom());

                        // 既読をマーク
                        fetch(`/chat/groups/${this.groupId}/read`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            }
                        });
                    }

                    this.lastTimestamp = data.server_time;
                }
            } catch (e) {
                console.error('Polling error:', e);
            }
        },

        scrollToBottom() {
            const container = document.getElementById('messages-container');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        }
    };
}

// 初期スクロール
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('messages-container');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }
});
</script>
@endsection
