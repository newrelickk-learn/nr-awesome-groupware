<?php

namespace App\Domains\FileManagement\Controllers;

use App\Domains\FileManagement\Models\FileFolder;
use App\Domains\FileManagement\Models\ManagedFile;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileController extends Controller
{
    public function index()
    {
        // ルートフォルダ一覧（parent_id が null）
        $folders = FileFolder::whereNull('parent_id')->orderBy('name')->get();

        // ルートファイル一覧（folder_id が null、かつ parent_file_id が null = 最新版のみ）
        $files = ManagedFile::whereNull('folder_id')
            ->whereNull('parent_file_id')
            ->with('user')
            ->orderBy('name')
            ->get();

        $currentFolder = null;
        $breadcrumbs = [];

        return view('domains.file-management.index', compact('folders', 'files', 'currentFolder', 'breadcrumbs'));
    }

    public function folderContents($id)
    {
        $folder = FileFolder::findOrFail($id);

        // サブフォルダ一覧
        $folders = FileFolder::where('parent_id', $id)->orderBy('name')->get();

        // フォルダ内ファイル一覧（最新版のみ）
        $files = ManagedFile::where('folder_id', $id)
            ->whereNull('parent_file_id')
            ->with('user')
            ->orderBy('name')
            ->get();

        // パンくずリストを構築
        $breadcrumbs = $this->buildBreadcrumbs($folder);
        $currentFolder = $folder;

        return view('domains.file-management.folder-contents', compact('folders', 'files', 'currentFolder', 'breadcrumbs'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:51200',
            'folder_id' => 'nullable|exists:file_folders,id',
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $uniqueName = Str::uuid() . '.' . $extension;
        $path = $file->storeAs('files', $uniqueName, 'public');

        ManagedFile::create([
            'folder_id' => $request->folder_id ?: null,
            'user_id' => Auth::id(),
            'name' => $originalName,
            'original_name' => $originalName,
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'version' => 1,
            'parent_file_id' => null,
        ]);

        $redirectRoute = $request->folder_id
            ? route('files.folders.show', $request->folder_id)
            : route('files.index');

        return redirect($redirectRoute)->with('success', 'ファイルをアップロードしました。');
    }

    public function download($id)
    {
        $file = ManagedFile::findOrFail($id);

        if (!Storage::disk('public')->exists($file->path)) {
            abort(404, 'ファイルが見つかりません。');
        }

        return Storage::disk('public')->download($file->path, $file->original_name);
    }

    public function uploadVersion(Request $request, $id)
    {
        $parentFile = ManagedFile::findOrFail($id);

        $request->validate([
            'file' => 'required|file|max:51200',
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $uniqueName = Str::uuid() . '.' . $extension;
        $path = $file->storeAs('files', $uniqueName, 'public');

        // 最新バージョン番号を取得
        $latestVersion = ManagedFile::where('parent_file_id', $parentFile->id)
            ->max('version');
        $newVersion = ($latestVersion ?? $parentFile->version) + 1;

        ManagedFile::create([
            'folder_id' => $parentFile->folder_id,
            'user_id' => Auth::id(),
            'name' => $parentFile->name,
            'original_name' => $originalName,
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'version' => $newVersion,
            'parent_file_id' => $parentFile->id,
        ]);

        $redirectRoute = $parentFile->folder_id
            ? route('files.folders.show', $parentFile->folder_id)
            : route('files.index');

        return redirect($redirectRoute)->with('success', 'バージョン ' . $newVersion . ' をアップロードしました。');
    }

    public function destroy($id)
    {
        $file = ManagedFile::findOrFail($id);

        // storage からも削除
        if (Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }

        // 子バージョンも削除
        foreach ($file->versions as $version) {
            if (Storage::disk('public')->exists($version->path)) {
                Storage::disk('public')->delete($version->path);
            }
            $version->delete();
        }

        $folderId = $file->folder_id;
        $file->delete();

        $redirectRoute = $folderId
            ? route('files.folders.show', $folderId)
            : route('files.index');

        return redirect($redirectRoute)->with('success', 'ファイルを削除しました。');
    }

    private function buildBreadcrumbs(FileFolder $folder): array
    {
        $breadcrumbs = [];
        $current = $folder;

        while ($current) {
            array_unshift($breadcrumbs, $current);
            $current = $current->parent;
        }

        return $breadcrumbs;
    }
}
