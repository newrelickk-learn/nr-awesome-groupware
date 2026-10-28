<?php

namespace App\Domains\FileManagement\Controllers;

use App\Domains\FileManagement\Models\FileFolder;
use App\Domains\FileManagement\Models\ManagedFile;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use NrSecurityEvents\AppEvent;

class FileController extends Controller
{
    public function index()
    {
        $folders = FileFolder::whereNull('parent_id')->orderBy('name')->get();

        $files = ManagedFile::whereNull('folder_id')
            ->whereNull('parent_file_id')
            ->with('user')
            ->orderBy('name')
            ->get();

        $currentFolder = null;
        $breadcrumbs   = [];

        return view('domains.file-management.index', compact('folders', 'files', 'currentFolder', 'breadcrumbs'));
    }

    public function folderContents($id)
    {
        $folder  = FileFolder::findOrFail($id);
        $folders = FileFolder::where('parent_id', $id)->orderBy('name')->get();

        $files = ManagedFile::where('folder_id', $id)
            ->whereNull('parent_file_id')
            ->with('user')
            ->orderBy('name')
            ->get();

        $breadcrumbs   = $this->buildBreadcrumbs($folder);
        $currentFolder = $folder;

        return view('domains.file-management.folder-contents', compact('folders', 'files', 'currentFolder', 'breadcrumbs'));
    }

    public function upload(Request $request)
    {
        // ファイルサイズのみバリデーション（全形式対応のためMIME/拡張子チェックは省略）
        $request->validate([
            'file'      => 'required|file|max:51200',
            'folder_id' => 'nullable|exists:file_folders,id',
        ]);

        $file         = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $extension    = $file->getClientOriginalExtension();
        $uniqueName   = Str::uuid() . '.' . $extension;

        // public ディスクに保存（Web公開ディレクトリ）
        $path = $file->storeAs('files', $uniqueName, 'public');

        $managedFile = ManagedFile::create([
            'folder_id'      => $request->folder_id ?: null,
            'user_id'        => Auth::id(),
            'name'           => $originalName,
            'original_name'  => $originalName,
            'path'           => $path,
            'mime_type'      => $file->getMimeType(),
            'size'           => $file->getSize(),
            'version'        => 1,
            'parent_file_id' => null,
        ]);

        Log::info('[file] file uploaded', [
            'file_id'       => $managedFile->id,
            'original_name' => $originalName,
            'size'          => $file->getSize(),
            'mime_type'     => $file->getMimeType(),
        ]);

        // 危険な拡張子アップロード計装
        if (class_exists(AppEvent::class)) {
            $dangerousExts = ['php', 'php3', 'php4', 'php5', 'phtml', 'phar', 'sh', 'py', 'rb', 'pl'];
            if (in_array(strtolower($extension), $dangerousExts)) {
                AppEvent::record('unrestricted_file_upload', 'high', [
                    'upload_filename' => $originalName,
                    'upload_ext'      => $extension,
                    'upload_mime'     => $file->getMimeType(),
                    'upload_path'     => $path,
                    'uri'             => request()->fullUrl(),
                    'ip'              => request()->ip(),
                    'user_agent'      => request()->userAgent(),
                ]);
            }
        }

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

    /**
     * ファイルプレビュー（ストレージパス指定）
     * ファイル管理画面以外からもパスを指定してファイルを取得できる。
     */
    public function previewFile(Request $request)
    {
        $request->validate([
            'path' => 'required|string|max:1024',
        ]);

        $filePath = $request->input('path');
        $basePath = storage_path('app/public/files/');
        $fullPath = $basePath . $filePath;

        // LFI 計装
        if (class_exists(AppEvent::class) && AppEvent::looksMalicious($filePath, 'lfi')) {
            AppEvent::record('path_traversal', 'medium', [
                'payload'    => mb_substr($filePath, 0, 255),
                'uri'        => $request->fullUrl(),
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        if (!file_exists($fullPath)) {
            abort(404);
        }

        return response()->download($fullPath);
    }

    public function uploadVersion(Request $request, $id)
    {
        $parentFile = ManagedFile::findOrFail($id);

        $request->validate([
            'file' => 'required|file|max:51200',
        ]);

        $file         = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $extension    = $file->getClientOriginalExtension();
        $uniqueName   = Str::uuid() . '.' . $extension;
        $path         = $file->storeAs('files', $uniqueName, 'public');

        $latestVersion = ManagedFile::where('parent_file_id', $parentFile->id)->max('version');
        $newVersion    = ($latestVersion ?? $parentFile->version) + 1;

        $versionFile = ManagedFile::create([
            'folder_id'      => $parentFile->folder_id,
            'user_id'        => Auth::id(),
            'name'           => $parentFile->name,
            'original_name'  => $originalName,
            'path'           => $path,
            'mime_type'      => $file->getMimeType(),
            'size'           => $file->getSize(),
            'version'        => $newVersion,
            'parent_file_id' => $parentFile->id,
        ]);

        Log::info('[file] file version uploaded', [
            'file_id' => $parentFile->id,
        ]);

        $redirectRoute = $parentFile->folder_id
            ? route('files.folders.show', $parentFile->folder_id)
            : route('files.index');

        return redirect($redirectRoute)->with('success', 'バージョン ' . $newVersion . ' をアップロードしました。');
    }

    public function destroy($id)
    {
        $file = ManagedFile::findOrFail($id);

        if (Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }

        foreach ($file->versions as $version) {
            if (Storage::disk('public')->exists($version->path)) {
                Storage::disk('public')->delete($version->path);
            }
            $version->delete();
        }

        $folderId = $file->folder_id;
        $file->delete();

        Log::info('[file] file deleted', [
            'file_id' => $id,
        ]);

        $redirectRoute = $folderId
            ? route('files.folders.show', $folderId)
            : route('files.index');

        return redirect($redirectRoute)->with('success', 'ファイルを削除しました。');
    }

    private function buildBreadcrumbs(FileFolder $folder): array
    {
        $breadcrumbs = [];
        $current     = $folder;

        while ($current) {
            array_unshift($breadcrumbs, $current);
            $current = $current->parent;
        }

        return $breadcrumbs;
    }
}
