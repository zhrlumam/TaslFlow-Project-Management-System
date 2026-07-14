<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withProviders([
        \App\Providers\AuthServiceProvider::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);

        // Register middleware aliases
        $middleware->alias([
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        // Handle 403 Authorization errors → render Inertia 403 page
        $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, Request $request) {
            if ($request->header('X-Inertia')) {
                // Try to extract permission name from the exception message
                $message = $e->getMessage();
                $requiredPermission = null;

                // Match patterns like "This action is unauthorized." or custom messages
                if (preg_match('/permission[:\s]+([a-z][a-z0-9-]+)/i', $message, $m)) {
                    $requiredPermission = $m[1];
                } elseif (preg_match('/Diperlukan permission:\s*([a-z][a-z0-9-]+)/i', $message, $m)) {
                    $requiredPermission = $m[1];
                }

                return \Inertia\Inertia::render('Error/403', [
                    'message'            => 'Anda tidak memiliki izin untuk melakukan aksi ini.',
                    'requiredPermission' => $requiredPermission,
                ])->toResponse($request)->setStatusCode(403);
            }
        });

        // Handle 404 Not Found → render Inertia 404 page
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, Request $request) {
            if ($request->header('X-Inertia')) {
                return \Inertia\Inertia::render('Error/404', [
                    'message' => 'Halaman yang Anda cari tidak ditemukan.',
                ])->toResponse($request)->setStatusCode(404);
            }
        });
    })->create();
