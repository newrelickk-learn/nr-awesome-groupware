<?php

namespace App\Domains\OrganizationUser\Controllers;

use App\Domains\OrganizationUser\Models\Organization;
use App\Domains\OrganizationUser\Requests\UpdateUserRequest;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UserController extends Controller
{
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

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $user->update($request->validated());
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
