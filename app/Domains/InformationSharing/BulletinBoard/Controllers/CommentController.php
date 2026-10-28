<?php

namespace App\Domains\InformationSharing\BulletinBoard\Controllers;

use App\Domains\InformationSharing\BulletinBoard\Models\BulletinComment;
use App\Domains\InformationSharing\BulletinBoard\Models\BulletinPost;
use App\Domains\NotificationSystem\Services\NotificationService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CommentController extends Controller
{
    public function __construct(private NotificationService $notificationService) {}

    public function store(Request $request, $postId)
    {
        $post = BulletinPost::findOrFail($postId);

        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        $comment = BulletinComment::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'body'    => $validated['body'],
        ]);

        Log::info('[bulletin] comment created', [
            'comment_id' => $comment->id,
            'post_id'    => $post->id,
            'user_id'    => Auth::id(),
        ]);

        // 投稿者が自分以外の場合は通知を送信
        if ($post->user_id !== Auth::id()) {
            $this->notificationService->send(
                userId: $post->user_id,
                type: 'bulletin_comment',
                title: Auth::user()->name . ' さんがあなたの投稿にコメントしました',
                body: $validated['body'],
                url: route('bulletin.posts.show', $post->id),
            );
        }

        return redirect()->route('bulletin.posts.show', $post->id)
            ->with('success', 'コメントを投稿しました。');
    }

    public function destroy($id)
    {
        $comment = BulletinComment::findOrFail($id);

        if ($comment->user_id !== Auth::id()) {
            abort(403);
        }

        $postId = $comment->post_id;
        $comment->delete();

        Log::info('[bulletin] comment deleted', [
            'comment_id' => $id,
        ]);

        return redirect()->route('bulletin.posts.show', $postId)
            ->with('success', 'コメントを削除しました。');
    }
}
