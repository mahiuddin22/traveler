<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureWebAdmin;
use App\Http\Middleware\EnsureWebUser;
use App\Http\Middleware\ResolveApiToken;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['traveler_auth_token']);
        $middleware->alias([
            'auth.api' => ResolveApiToken::class.':required',
            'optional.auth.api' => ResolveApiToken::class.':optional',
            'admin.api' => EnsureAdmin::class,
            'user.web' => EnsureWebUser::class,
            'admin.web' => EnsureWebAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (ValidationException $e, Request $request) {
            if (! ($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => ['errors' => $e->errors()],
            ], 422);
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if (! ($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Request failed.',
                'data' => null,
            ], $e->getStatusCode());
        });
    })->create();
