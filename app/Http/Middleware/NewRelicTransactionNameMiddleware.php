<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * トランザクション名と送信元を New Relic に付ける。
 * ルートにない URL への 404 や、ログイン前のリダイレクトでも動くように、グローバルに登録する。
 */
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
            // 例外によるレスポンスは bootstrap/app.php で送信済み。ここで文字列だけを送ると
            // 上書きされて error.class が NoticedError になる
            if ($status >= 400 && empty($response->exception)) {
                newrelic_notice_error("HTTP $status: {$request->method()} {$request->path()}");
            }
        }

        return $response;
    }
}
