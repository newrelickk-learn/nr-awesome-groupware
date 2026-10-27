<?php

namespace App\Domains\SystemAdministration\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use NrSecurityEvents\AppEvent;

class StatusController extends Controller
{
    public function index(Request $request)
    {
        // 機密情報露出計装
        if (class_exists(AppEvent::class)) {
            AppEvent::record('sensitive_info_exposure', 'medium', [
                'uri'        => $request->fullUrl(),
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        // ?debug=1 でシステム詳細情報を出力（デバッグ支援用）
        if ($request->input('debug') === '1') {
            phpinfo();
            exit;
        }

        $status = [
            'app_env'     => config('app.env'),
            'app_debug'   => config('app.debug'),
            'php_version' => PHP_VERSION,
            'db_status'   => $this->checkDb(),
            'server'      => $_SERVER['SERVER_SOFTWARE'] ?? 'unknown',
        ];

        return response()->json($status);
    }

    private function checkDb(): string
    {
        try {
            DB::connection()->getPdo();
            return 'ok';
        } catch (\Exception $e) {
            return 'error: ' . $e->getMessage();
        }
    }
}
