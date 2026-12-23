<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use NrSecurityEvents\AppEvent;
use Symfony\Component\HttpFoundation\Response;

class AuditUserAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!class_exists(AppEvent::class)) {
            return $response;
        }

        $userId = $request->route('user')?->id ?? $request->route('id');
        if (!$userId) {
            return $response;
        }

        $user = \App\Models\User::find($userId);

        // 名簿(/users)などアプリ内リンクからの閲覧（同一ホストのRefererあり）は正規の動線なので記録しない。
        // URL直打ち・スクリプトによる連番アクセス（Refererなし/外部）のみを列挙として扱う。
        // admin@example.com へのアクセスは動線に関わらず常に記録する。
        $referer = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);
        $viaUi   = $referer !== null && $referer === $request->getHost();

        if ($user && $user->email === 'admin@example.com') {
            AppEvent::record('honeytoken_triggered', 'high', [
                'token'      => 'user_admin_default_creds',
                'uri'        => $request->fullUrl(),
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        if ($viaUi) {
            return $response;
        }

        AppEvent::record('user_enumeration', 'medium', [
            'target_user_id' => $userId,
            'uri'            => $request->fullUrl(),
            'ip'             => $request->ip(),
            'user_agent'     => $request->userAgent(),
        ]);

        return $response;
    }
}
