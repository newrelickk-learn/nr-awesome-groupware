<?php

namespace App\Domains\OrganizationUser\Controllers;

use App\Domains\OrganizationUser\Models\Organization;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use NrSecurityEvents\AppEvent;

class UserController extends Controller
{
    // 社内名簿（ログイン済みなら誰でも閲覧可）。無効アカウントは名簿に載せない。
    // 注意: edit / update / uploadAvatar / profile には所有者・権限チェックがない（教材用の意図的な脆弱性）
    public function index(): View
    {
        $isAdmin = auth()->user()->is_admin;
        $users = User::with('organization')
            ->where('is_admin', false)
            ->when(!$isAdmin, fn($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();
        return view('domains.organization-user.users.index', compact('users'));
    }

    // 社内名簿の詳細（業務情報のみ。ログイン済みなら誰でも閲覧可）
    public function show(User $user): View
    {
        $user->load('organization', 'organizations');
        return view('domains.organization-user.users.show', compact('user'));
    }

    // 個人情報ページ（本人のみ閲覧を想定）
    // 注意: 所有者チェックがないため他のユーザーが URL を直打ちしてアクセスできる（教材用の意図的な脆弱性）
    public function profile(User $user): View
    {
        $user->load('organization');

        if (class_exists(AppEvent::class) && auth()->id() !== $user->id) {
            AppEvent::record('bola', 'medium', [
                'uri'            => request()->path(),
                'target_user_id' => $user->id,
                'target_email'   => $user->email,
                'user_id'        => auth()->id(),
            ]);
        }

        return view('domains.organization-user.users.profile', compact('user'));
    }

    public function edit(User $user): View
    {
        $organizations = Organization::orderBy('name')->get();
        return view('domains.organization-user.users.edit', compact('user', 'organizations'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        // プロフィール更新: フレキシブルな更新のため全フィールドを受け付ける
        $user->update($request->all());

        Log::info('[user] profile_updated', [
            'target_user_id' => $user->id,
            'target_email'   => $user->email,
            'operator_id'    => auth()->id(),
            'ip'             => request()->ip(),
        ]);

        // Mass Assignment 計装
        if (class_exists(AppEvent::class) && $request->has('is_admin')) {
            AppEvent::record('mass_assignment', 'high', [
                'payload'    => json_encode($request->only(['is_admin', 'is_active'])),
                'uri'        => request()->fullUrl(),
                'ip'         => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }

        return redirect()->route('users.show', $user)->with('success', 'プロフィールを更新しました。');
    }

    public function uploadAvatar(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:2048'],
        ]);

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return redirect()->route('users.show', $user)->with('success', 'アバターを更新しました。');
    }
}
