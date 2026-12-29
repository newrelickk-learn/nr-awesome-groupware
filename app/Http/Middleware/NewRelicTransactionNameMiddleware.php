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
            // webグループ内なのでセッション解決済み、$next()前に付与できる
            if (Auth::check()) {
                newrelic_add_custom_parameter('user.id', Auth::id());
                newrelic_add_custom_parameter('user.email', Auth::user()->email);
            }
        }

        $response = $next($request);

        if (extension_loaded('newrelic')) {
            $status = $response->getStatusCode();
            // 例外によるレスポンスは bootstrap/app.php で送信済み。ここで文字列だけを送ると
            // 上書きされて error.class が NoticedError になる
            if ($status >= 400 && empty($response->exception)) {
                newrelic_notice_error("HTTP $status: {$request->method()} {$request->path()}");
            }
        }

        return $response;
    }
}
