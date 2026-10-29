<?php

namespace App\Domains\Communication\Messaging\Controllers;

use App\Domains\Communication\Messaging\Models\Message;
use App\Domains\Communication\Messaging\Requests\MessageRequest;
use App\Domains\Communication\Messaging\Requests\ReplyRequest;
use App\Domains\NotificationSystem\Services\NotificationService;
use App\Http\Controllers\Controller;
use App\Models\User;
use AuthzRadar\Laravel\ChecksOwnership;
use AuthzRadar\Telemetry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    use ChecksOwnership;
    public function __construct(private NotificationService $notificationService)
    {
    }

    public function inbox()
    {
        $messages = Message::where('recipient_id', Auth::id())
            ->where('deleted_by_recipient', false)
            ->whereNull('parent_id')
            ->with('sender')
            ->latest()
            ->paginate(20);

        return view('domains.messaging.inbox', compact('messages'));
    }

    public function sent()
    {
        $messages = Message::where('sender_id', Auth::id())
            ->where('deleted_by_sender', false)
            ->whereNull('parent_id')
            ->with('recipient')
            ->latest()
            ->paginate(20);

        return view('domains.messaging.sent', compact('messages'));
    }

    public function create(Request $request)
    {
        $users = User::where('id', '!=', Auth::id())->orderBy('name')->get();
        $recipientId = $request->query('to');
        return view('domains.messaging.create', compact('users', 'recipientId'));
    }

    public function store(MessageRequest $request)
    {
        $data = $request->validated();
        $data['sender_id'] = Auth::id();

        $message = Message::create($data);

        Log::info('[messaging] message sent', [
            'message_id'   => $message->id,
            'recipient_id' => $message->recipient_id,
        ]);

        // 受信者に通知
        $this->notificationService->send(
            $message->recipient_id,
            'message',
            '新しいメッセージが届きました',
            Auth::user()->name . ' から: ' . $message->subject,
            route('messages.show', $message)
        );

        return redirect()->route('messages.sent')
            ->with('success', 'メッセージを送信しました。');
    }

    public function show(Message $message)
    {
        $userId = Auth::id();

        // アクセス権チェック
        if ($message->sender_id !== $userId && $message->recipient_id !== $userId) {
            abort(403);
        }

        // AuthzRadar: 送信者または受信者が自分かを owner_match として記録
        if (class_exists(Telemetry::class)) {
            $ownerMatch = $message->sender_id === $userId || $message->recipient_id === $userId;
            app(Telemetry::class)->ownership('message', $ownerMatch);
            $ownerMatch ? app(Telemetry::class)->allow() : app(Telemetry::class)->deny('owner_mismatch');
        }

        // 削除済みチェック
        if ($message->recipient_id === $userId && $message->deleted_by_recipient) {
            abort(404);
        }
        if ($message->sender_id === $userId && $message->deleted_by_sender) {
            abort(404);
        }

        // 未読なら既読マーク
        if ($message->recipient_id === $userId && is_null($message->read_at)) {
            $message->update(['read_at' => now()]);
        }

        $message->load(['sender', 'recipient', 'replies.sender', 'replies.recipient']);

        return view('domains.messaging.show', compact('message'));
    }

    public function reply(ReplyRequest $request, Message $message)
    {
        $userId = Auth::id();

        // アクセス権チェック
        if ($message->sender_id !== $userId && $message->recipient_id !== $userId) {
            abort(403);
        }

        // 返信先（元メッセージの相手）
        $recipientId = $message->sender_id === $userId
            ? $message->recipient_id
            : $message->sender_id;

        $reply = Message::create([
            'sender_id'    => $userId,
            'recipient_id' => $recipientId,
            'subject'      => 'Re: ' . $message->subject,
            'body'         => $request->validated()['body'],
            'parent_id'    => $message->id,
        ]);

        Log::info('[messaging] message replied', [
            'message_id' => $reply->id,
            'parent_id'  => $message->id,
        ]);

        // 受信者に通知
        $this->notificationService->send(
            $recipientId,
            'message',
            '返信が届きました',
            Auth::user()->name . ' から: ' . $reply->subject,
            route('messages.show', $message)
        );

        return redirect()->route('messages.show', $message)
            ->with('success', '返信を送信しました。');
    }

    public function destroy(Message $message)
    {
        $userId = Auth::id();

        if ($message->sender_id === $userId) {
            $message->update(['deleted_by_sender' => true]);
        } elseif ($message->recipient_id === $userId) {
            $message->update(['deleted_by_recipient' => true]);
        } else {
            abort(403);
        }

        Log::info('[messaging] message deleted', [
            'message_id' => $message->id,
        ]);

        return redirect()->route('messages.inbox')
            ->with('success', 'メッセージを削除しました。');
    }
}
