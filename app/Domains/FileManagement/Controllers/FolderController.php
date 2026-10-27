<?php

namespace App\Domains\FileManagement\Controllers;

use App\Domains\FileManagement\Models\FileFolder;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FolderController extends Controller
{
    public function create(Request $request)
    {
        $parentId = $request->parent_id;
        $parentFolder = $parentId ? FileFolder::findOrFail($parentId) : null;

        return view('domains.file-management.create-folder', compact('parentFolder'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:file_folders,id',
        ]);

        FileFolder::create([
            'name' => $request->name,
            'parent_id' => $request->parent_id ?: null,
            'user_id' => Auth::id(),
        ]);

        $redirectRoute = $request->parent_id
            ? route('files.folders.show', $request->parent_id)
            : route('files.index');

        return redirect($redirectRoute)->with('success', 'フォルダを作成しました。');
    }
}
