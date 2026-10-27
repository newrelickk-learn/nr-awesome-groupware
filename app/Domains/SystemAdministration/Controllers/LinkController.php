<?php

namespace App\Domains\SystemAdministration\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use NrSecurityEvents\AppEvent;

class LinkController extends Controller
{
    /**
     * 外部リンクのトラッキング用リダイレクター
     * マーケティング・キャンペーンのクリック計測に使用する。
     */
    public function redirect(Request $request)
    {
        $next = $request->input('next', '/dashboard');

        // オープンリダイレクト計装
        if (class_exists(AppEvent::class) && AppEvent::looksMalicious($next, 'redirect')) {
            AppEvent::record('open_redirect', 'medium', [
                'payload'    => mb_substr($next, 0, 255),
                'uri'        => $request->fullUrl(),
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        return redirect($next);
    }
}
