<?php

namespace App\Domains\InformationSharing\FileSharing\Controllers;

use App\Domains\InformationSharing\FileSharing\Models\SharedFile;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileSharingController extends Controller
{
    public function index()
    {
        $files = SharedFile::where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('domains.file-sharing.index', compact('files'));
    }

    public function create()
    {
        return view('domains.file-sharing.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'file'       => 'required|file|max:102400',
            'is_public'  => 'nullable|boolean',
            'password'   => 'nullable|string|max:255',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $uploadedFile = $request->file('file');
        $token = Str::random(32);
        $path = $uploadedFile->store('shared', 'public');

        $sharedFile = SharedFile::create([
            'user_id'    => Auth::id(),
            'name'       => $uploadedFile->getClientOriginalName(),
            'path'       => $path,
            'size'       => $uploadedFile->getSize(),
            'token'      => $token,
            'is_public'  => $request->boolean('is_public', true),
            'password'   => $validated['password'] ? Hash::make($validated['password']) : null,
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()->route('file-sharing.show', $sharedFile->id)
            ->with('success', 'ファイルをアップロードしました。');
    }

    public function show($id)
    {
        $file = SharedFile::where('user_id', Auth::id())->findOrFail($id);
        $shareUrl = route('share.show', $file->token);

        return view('domains.file-sharing.show', compact('file', 'shareUrl'));
    }

    public function destroy($id)
    {
        $file = SharedFile::where('user_id', Auth::id())->findOrFail($id);

        Storage::disk('public')->delete($file->path);
        $file->delete();

        return redirect()->route('file-sharing.index')
            ->with('success', 'ファイルを削除しました。');
    }
}
