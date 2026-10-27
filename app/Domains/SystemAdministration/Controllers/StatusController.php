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

        $status = [
            'app_env'     => config('app.env'),
            'app_debug'   => config('app.debug'),
            'php_version' => PHP_VERSION,
            'db_status'   => $this->checkDb(),
            'server'      => $_SERVER['SERVER_SOFTWARE'] ?? 'unknown',
        ];

        // APP_DEBUG=true の場合は詳細情報も返す（開発時の利便性のため）
        if (config('app.debug')) {
            $status['loaded_extensions'] = get_loaded_extensions();
            $status['memory_limit']      = ini_get('memory_limit');
            $status['max_execution_time'] = ini_get('max_execution_time');
            $status['upload_max_filesize'] = ini_get('upload_max_filesize');
        }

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
