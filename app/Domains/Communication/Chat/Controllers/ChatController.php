<?php

namespace App\Domains\Communication\Chat\Controllers;

use App\Domains\Communication\Chat\Models\ChatGroup;
use App\Domains\Communication\Chat\Models\ChatGroupMember;
use App\Domains\Communication\Chat\Models\ChatMessage;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // 参加しているグループ一覧を取得
        $groups = ChatGroup::whereHas('members', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with(['members' => function ($q) use ($userId) {
            $q->where('user_id', $userId);
        }])->withCount(['messages as unread_count' => function ($q) use ($userId) {
            $member = ChatGroupMember::where('user_id', $userId);
            $q->whereRaw('chat_messages.created_at > COALESCE((SELECT last_read_at FROM chat_group_members WHERE chat_group_id = chat_messages.chat_group_id AND user_id = ?), "1970-01-01")', [$userId]);
        }])->latest()->get();

        return view('domains.chat.index', compact('groups'));
    }

    public function createGroup()
    {
        $users = User::where('id', '!=', Auth::id())->orderBy('name')->get();
        return view('domains.chat.create-group', compact('users'));
    }

    public function storeGroup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'members' => 'array',
            'members.*' => 'exists:users,id',
        ]);

        $group = ChatGroup::create([
            'name' => $request->name,
            'created_by' => Auth::id(),
        ]);

        // 自分をメンバーに追加
        ChatGroupMember::create([
            'chat_group_id' => $group->id,
            'user_id' => Auth::id(),
            'joined_at' => now(),
        ]);

        // 選択されたメンバーを追加
        if ($request->members) {
            foreach ($request->members as $memberId) {
                if ($memberId != Auth::id()) {
                    ChatGroupMember::create([
                        'chat_group_id' => $group->id,
                        'user_id' => $memberId,
                        'joined_at' => now(),
                    ]);
                }
            }
        }

        return redirect()->route('chat.groups.show', $group->id)
            ->with('success', 'グループを作成しました。');
    }

    public function show($id)
    {
        $group = ChatGroup::findOrFail($id);
        $userId = Auth::id();

        // メンバーであることを確認
        $member = ChatGroupMember::where('chat_group_id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        // メッセージ一覧（最新50件）
        $messages = ChatMessage::where('chat_group_id', $id)
            ->with('user')
            ->latest()
            ->limit(50)
            ->get()
            ->reverse()
            ->values();

        // last_read_at を更新
        $member->update(['last_read_at' => now()]);

        // グループメンバー一覧
        $members = $group->members;

        return view('domains.chat.show', compact('group', 'messages', 'members'));
    }

    public function sendMessage(Request $request, $id)
    {
        $group = ChatGroup::findOrFail($id);
        $userId = Auth::id();

        // メンバーであることを確認
        ChatGroupMember::where('chat_group_id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $request->validate([
            'body' => 'nullable|string|max:5000',
            'file' => 'nullable|file|max:10240',
        ]);

        if (!$request->body && !$request->hasFile('file')) {
            return back()->with('error', 'メッセージかファイルを入力してください。');
        }

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('chat', 'public');
            $fileName = $file->getClientOriginalName();
        }

        ChatMessage::create([
            'chat_group_id' => $id,
            'user_id' => $userId,
            'body' => $request->body,
            'file_path' => $filePath,
            'file_name' => $fileName,
        ]);

        // 既読を更新
        ChatGroupMember::where('chat_group_id', $id)
            ->where('user_id', $userId)
            ->update(['last_read_at' => now()]);

        return back()->with('success', 'メッセージを送信しました。');
    }

    public function fetchMessages(Request $request, $id)
    {
        $group = ChatGroup::findOrFail($id);
        $userId = Auth::id();

        // メンバーであることを確認
        ChatGroupMember::where('chat_group_id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $query = ChatMessage::where('chat_group_id', $id)->with('user');

        if ($request->since) {
            $query->where('created_at', '>', $request->since);
        }

        $messages = $query->orderBy('created_at')->get();

        // メンバーの既読状況を取得
        $memberReadTimes = ChatGroupMember::where('chat_group_id', $id)
            ->get()
            ->keyBy('user_id');

        $result = $messages->map(function ($msg) use ($memberReadTimes, $userId) {
            $readCount = $memberReadTimes->filter(function ($m) use ($msg) {
                return $m->last_read_at && $m->last_read_at >= $msg->created_at;
            })->count();

            return [
                'id' => $msg->id,
                'user_id' => $msg->user_id,
                'user_name' => $msg->user->name,
                'body' => $msg->body,
                'file_path' => $msg->file_path,
                'file_name' => $msg->file_name,
                'file_url' => $msg->file_path ? route('chat.files.download', $msg->id) : null,
                'created_at' => $msg->created_at->toIso8601String(),
                'created_at_human' => $msg->created_at->format('H:i'),
                'is_mine' => $msg->user_id === $userId,
                'read_count' => $readCount,
            ];
        });

        return response()->json([
            'messages' => $result,
            'server_time' => now()->toIso8601String(),
        ]);
    }

    public function markRead($id)
    {
        $userId = Auth::id();

        ChatGroupMember::where('chat_group_id', $id)
            ->where('user_id', $userId)
            ->update(['last_read_at' => now()]);

        return response()->json(['status' => 'ok']);
    }

    public function downloadFile($id)
    {
        $message = ChatMessage::findOrFail($id);
        $userId = Auth::id();

        // メンバーであることを確認
        ChatGroupMember::where('chat_group_id', $message->chat_group_id)
            ->where('user_id', $userId)
            ->firstOrFail();

        if (!$message->file_path) {
            abort(404);
        }

        return Storage::disk('public')->download($message->file_path, $message->file_name);
    }
}
