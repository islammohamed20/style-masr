<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $csrfExcept = [
            'payment/callback/*',
            'payment/webhook/*',
            'api/shein/*',
            'api/shein/products',
            'api/shein/categories',
            'api/shein/status',
            'api/reqable-report',
            'api/shein-live/*',
        ];

        if (env('APP_ENV') === 'testing') {
            $csrfExcept = ['*'];
        }

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
            'admin.passkey' => \App\Http\Middleware\AdminPasskeyMiddleware::class,
            'maintenance' => \App\Http\Middleware\CheckMaintenance::class,
            'reqable.key' => \App\Http\Middleware\VerifyReqableApiKey::class,
        ]);

        // Security: Trust only known proxies (loopback + private subnets)
        $middleware->trustProxies(at: ['127.0.0.1', '::1', '10.0.0.0/8', '172.16.0.0/12', '192.168.0.0/16']);

        // Allow external payment gateways to post callbacks/webhooks.
        $middleware->validateCsrfTokens(except: $csrfExcept);

        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\ForceHttps::class,
            \App\Http\Middleware\CheckMaintenance::class,
            \App\Http\Middleware\MergeGuestCart::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, \Illuminate\Http\Request $request) {
            if (!$request->expectsJson()) {
                if (str_starts_with($request->path(), 'control-style')) {
                    return redirect()->route('control-style.login');
                }
                return redirect()->route('login');
            }
        });
    })->create();
