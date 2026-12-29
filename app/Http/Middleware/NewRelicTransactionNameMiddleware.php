<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class NewRelicTransactionNameMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (extension_loaded('newrelic')) {
            $method = $request->method();
            $path = '/' . ltrim($request->path(), '/');
            // 動的セグメント（数値IDやUUID）をプレースホルダーに正規化
            $normalized = preg_replace('/\/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/i', '/{id}', $path);
            $normalized = preg_replace('/\/\d+/', '/{id}', $normalized);
            newrelic_name_transaction($method . ' ' . $normalized);

            newrelic_add_custom_parameter('client.ip', $request->ip());
        }

        $response = $next($request);

        if (extension_loaded('newrelic')) {
            $status = $response->getStatusCode();
            if ($status >= 400) {
                newrelic_notice_error("HTTP $status: {$request->method()} {$request->path()}");
            }
            // $next()後にセッションが解決されているためここでAuth::check()が使える
            if (Auth::check()) {
                newrelic_add_custom_parameter('user.id', Auth::id());
                newrelic_add_custom_parameter('user.email', Auth::user()->email);
            }
        }

        return $response;
    }
}
