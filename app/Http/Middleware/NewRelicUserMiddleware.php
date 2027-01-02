<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * ログイン中のユーザーを New Relic のトランザクションに付ける。
 * セッション解決後に動く必要があるため、web グループに登録する。
 */
class NewRelicUserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (extension_loaded('newrelic') && Auth::check()) {
            newrelic_add_custom_parameter('user.id', Auth::id());
            newrelic_add_custom_parameter('user.email', Auth::user()->email);
        }

        return $next($request);
    }
}
