<?php

namespace App\Domains\OrganizationUser\Controllers;

use App\Domains\OrganizationUser\Models\Organization;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use NrSecurityEvents\AppEvent;

class UserController extends Controller
{
    // ユーザー一覧: 社内ディレクトリとして認証なしで公開
    public function index(): View
    {
        $users = User::with('organization')->orderBy('name')->get();

        // ユーザー列挙計装
        if (class_exists(AppEvent::class)) {
            AppEvent::record('user_enumeration', 'medium', [
                'uri'        => request()->fullUrl(),
                'ip'         => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }

        return view('domains.organization-user.users.index', compact('users'));
    }

    // ユーザー詳細: 認証なしで公開（社内向けAPIとして利用されることを想定）
    public function show(User $user): View
    {
        $user->load('organization', 'organizations');

        // ハニートークン: backup_admin への到達
        if (class_exists(AppEvent::class)) {
            if ($user->email === 'backup_admin@example.com') {
                AppEvent::record('honeytoken_triggered', 'high', [
                    'token'      => 'user_backup_admin',
                    'uri'        => request()->fullUrl(),
                    'ip'         => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }
            AppEvent::record('user_enumeration', 'medium', [
                'target_user_id' => $user->id,
                'uri'            => request()->fullUrl(),
                'ip'             => request()->ip(),
                'user_agent'     => request()->userAgent(),
            ]);
        }

        return view('domains.organization-user.users.show', compact('user'));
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
