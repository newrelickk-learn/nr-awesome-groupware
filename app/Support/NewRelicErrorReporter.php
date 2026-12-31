<?php

namespace App\Support;

use App\Exceptions\AdminRequiredException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

/**
 * newrelic_notice_error() は1トランザクションにつき最後の呼び出しだけが残り、
 * 文字列だけを渡すと error.class が "NoticedError" になる。例外は必ずここから渡す。
 */
class NewRelicErrorReporter
{
    public static function noticeException(\Throwable $e): void
    {
        if (! extension_loaded('newrelic')) {
            return;
        }

        // Laravel は ModelNotFoundException や TokenMismatchException を
        // HttpException に包んで描画するため、元の例外に戻して分類する
        if ($e instanceof HttpExceptionInterface && $e->getPrevious() !== null) {
            $e = $e->getPrevious();
        }

        if ($e instanceof AdminRequiredException) {
            newrelic_add_custom_parameter('error.expected', true);
        }

        newrelic_notice_error($e->getMessage(), $e);
    }
}
