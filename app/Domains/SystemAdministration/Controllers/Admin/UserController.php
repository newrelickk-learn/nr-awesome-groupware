<?php

namespace App\Domains\SystemAdministration\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('organization')->orderBy('name')->paginate(20);
        return view('domains.admin.users.index', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('domains.admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'is_admin' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $before = $user->only(['name', 'email', 'is_admin', 'is_active']);

        $user->update([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'is_admin' => $request->boolean('is_admin'),
            'is_active' => $request->boolean('is_active'),
        ]);

        $changed = array_diff_assoc($user->only(['name', 'email', 'is_admin', 'is_active']), $before);

        if (isset($changed['is_admin'])) {
            Log::warning('[admin] is_admin_changed', [
                'target_user_id' => $user->id,
                'target_email'   => $user->email,
                'before'         => $before['is_admin'],
                'after'          => $user->is_admin,
                'operator_id'    => auth()->id(),
                'ip'             => request()->ip(),
            ]);
        }

        if (!empty($changed)) {
            Log::info('[admin] user_updated', [
                'target_user_id' => $user->id,
                'target_email'   => $user->email,
                'changed'        => $changed,
                'operator_id'    => auth()->id(),
                'ip'             => request()->ip(),
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'ユーザー情報を更新しました。');
    }

    public function toggle($id)
    {
        $user = User::findOrFail($id);
        $before = $user->is_active;
        $user->update(['is_active' => !$user->is_active]);

        Log::info('[admin] user_toggled', [
            'target_user_id' => $user->id,
            'target_email'   => $user->email,
            'before'         => $before,
            'after'          => $user->is_active,
            'operator_id'    => auth()->id(),
            'ip'             => request()->ip(),
        ]);

        $status = $user->is_active ? '有効化' : '無効化';
        return redirect()->route('admin.users.index')
            ->with('success', "ユーザーを{$status}しました。");
    }
}
