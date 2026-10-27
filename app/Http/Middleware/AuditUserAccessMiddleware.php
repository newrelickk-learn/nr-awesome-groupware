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
        if ($user && $user->email === 'backup_admin@example.com') {
            AppEvent::record('honeytoken_triggered', 'high', [
                'token'      => 'user_backup_admin',
                'uri'        => $request->fullUrl(),
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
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
