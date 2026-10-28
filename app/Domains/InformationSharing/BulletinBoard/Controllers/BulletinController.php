<?php

namespace App\Domains\InformationSharing\BulletinBoard\Controllers;

use App\Domains\InformationSharing\BulletinBoard\Models\BulletinCategory;
use App\Domains\InformationSharing\BulletinBoard\Models\BulletinPost;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BulletinController extends Controller
{
    public function index()
    {
        $categories = BulletinCategory::with(['posts' => function ($q) {
            $q->latest()->limit(3)->with('user');
        }])->get();

        return view('domains.bulletin.index', compact('categories'));
    }

    public function category($id)
    {
        $category = BulletinCategory::findOrFail($id);
        $posts = BulletinPost::where('category_id', $id)
            ->with('user')
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(20);

        return view('domains.bulletin.category', compact('category', 'posts'));
    }

    public function create()
    {
        $categories = BulletinCategory::orderBy('name')->get();
        return view('domains.bulletin.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:bulletin_categories,id',
            'title'       => 'required|string|max:255',
            'body'        => 'required|string',
        ]);

        $post = BulletinPost::create([
            'category_id' => $validated['category_id'],
            'user_id'     => Auth::id(),
            'title'       => $validated['title'],
            'body'        => $validated['body'],
            'is_pinned'   => false,
        ]);

        Log::info('[bulletin] post created', [
            'post_id'     => $post->id,
            'category_id' => $post->category_id,
            'user_id'     => Auth::id(),
        ]);

        return redirect()->route('bulletin.posts.show', $post->id)
            ->with('success', '投稿を作成しました。');
    }

    public function show($id)
    {
        $post = BulletinPost::with(['user', 'category', 'comments.user'])->findOrFail($id);
        return view('domains.bulletin.show', compact('post'));
    }

    public function edit($id)
    {
        $post = BulletinPost::findOrFail($id);

        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $categories = BulletinCategory::orderBy('name')->get();
        return view('domains.bulletin.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $post = BulletinPost::findOrFail($id);

        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:bulletin_categories,id',
            'title'       => 'required|string|max:255',
            'body'        => 'required|string',
        ]);

        $post->update($validated);

        Log::info('[bulletin] post updated', [
            'post_id' => $post->id,
        ]);

        return redirect()->route('bulletin.posts.show', $post->id)
            ->with('success', '投稿を更新しました。');
    }

    public function destroy($id)
    {
        $post = BulletinPost::findOrFail($id);

        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $categoryId = $post->category_id;
        $post->delete();

        Log::info('[bulletin] post deleted', [
            'post_id'     => $id,
            'category_id' => $categoryId,
        ]);

        return redirect()->route('bulletin.category', $categoryId)
            ->with('success', '投稿を削除しました。');
    }
}
