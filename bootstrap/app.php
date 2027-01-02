<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin'       => \App\Http\Middleware\AdminMiddleware::class,
            'audit.user'  => \App\Http\Middleware\AuditUserAccessMiddleware::class,
        ]);

        $middleware->append(\App\Http\Middleware\NewRelicTransactionNameMiddleware::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\NewRelicUserMiddleware::class);

        // API的に利用されるエンドポイントはCSRF検証を除外
        $middleware->validateCsrfTokens(except: [
            'users/*/avatar',
            'users/*',
            'files/preview',
            'chat/groups/*/webhook-test',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (\Throwable $e): void {
            \App\Support\NewRelicErrorReporter::noticeException($e);
        });

        // 404/403/419 など report() の対象外の例外も、例外クラス付きで New Relic に送る
        $exceptions->respond(function (Response $response, \Throwable $e): Response {
            if ($response->getStatusCode() >= 400) {
                \App\Support\NewRelicErrorReporter::noticeException($e);
            }

            return $response;
        });
    })->create();
