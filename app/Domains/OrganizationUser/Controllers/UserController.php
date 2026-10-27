<?php

namespace App\Domains\OrganizationUser\Controllers;

use App\Domains\OrganizationUser\Models\Organization;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use NrSecurityEvents\AppEvent;

class UserController extends Controller
{
    // 社内ディレクトリとして公開（認証不要）
    public function index(): View
    {
        $users = User::with('organization')->orderBy('name')->get();
        return view('domains.organization-user.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $user->load('organization', 'organizations');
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
