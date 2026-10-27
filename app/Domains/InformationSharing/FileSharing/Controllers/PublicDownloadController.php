<?php

namespace App\Domains\InformationSharing\FileSharing\Controllers;

use App\Domains\InformationSharing\FileSharing\Models\SharedFile;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PublicDownloadController extends Controller
{
    public function show($token)
    {
        $file = SharedFile::where('token', $token)->firstOrFail();

        if ($file->isExpired()) {
            return view('domains.file-sharing.public-download', [
                'file'    => $file,
                'expired' => true,
                'error'   => 'このファイルの共有リンクは有効期限が切れています。',
            ]);
        }

        return view('domains.file-sharing.public-download', [
            'file'        => $file,
            'expired'     => false,
            'hasPassword' => $file->password !== null,
        ]);
    }

    public function download(Request $request, $token)
    {
        $file = SharedFile::where('token', $token)->firstOrFail();

        if ($file->isExpired()) {
            return back()->with('error', 'このファイルの共有リンクは有効期限が切れています。');
        }

        // パスワードチェック
        if ($file->password !== null) {
            $request->validate([
                'password' => 'required|string',
            ]);

            if (!Hash::check($request->input('password'), $file->password)) {
                return back()->with('error', 'パスワードが正しくありません。');
            }
        }

        if (!Storage::disk('public')->exists($file->path)) {
            abort(404, 'ファイルが見つかりません。');
        }

        $file->increment('download_count');

        return Storage::disk('public')->download($file->path, $file->name);
    }
}
