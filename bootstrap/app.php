<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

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

        $middleware->appendToGroup('web', \App\Http\Middleware\NewRelicTransactionNameMiddleware::class);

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
            if (extension_loaded('newrelic')) {
                newrelic_notice_error($e->getMessage(), $e);
            }
        });
    })->create();
