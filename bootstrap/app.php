<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Prepend ensures it runs before authentication checks
        $middleware->prepend(App\Http\Middleware\ForceJsonResponse::class);

        $middleware->alias([
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Validation Errors
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'The given data was invalid.',
                'errors' => $e->errors(),
            ], 422);
        });

        // 404 Errors
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'The requested resource or endpoint was not found.',
                'errors' => null,
            ], 404);
        });

        // 401 Errors
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthenticated. Please provide a valid token.',
                'errors' => null,
            ], 401);
        });

        // General Fallback for 500 Errors (The Custom Message)
        $exceptions->render(function (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'An unexpected server error occurred.',
                // Only show the real error message if we are in local/debug mode
                'errors'  => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        });

        // Force JSON for everything else
        $exceptions->shouldRenderJsonWhen(fn() => true);
    })->create();
