<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Handle Authorization Exceptions (403)
        $this->renderable(function (AuthorizationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Anda tidak memiliki izin untuk melakukan aksi ini.',
                    'error' => $e->getMessage(),
                ], 403);
            }

            if ($request->inertia()) {
                return Inertia::render('Error/403', [
                    'requiredPermission' => $this->extractPermissionFromMessage($e->getMessage()),
                    'message' => 'Anda tidak memiliki izin untuk mengakses resource ini.',
                ])->toResponse($request)->setStatusCode(403);
            }

            return response()->view('errors.403', [
                'message' => 'Anda tidak memiliki izin untuk mengakses halaman ini.',
            ], 403);
        });

        // Handle 404 Not Found
        $this->renderable(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 404) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Resource tidak ditemukan.',
                    ], 404);
                }

                if ($request->inertia()) {
                    return Inertia::render('Error/404', [
                        'message' => 'Halaman yang Anda cari tidak ditemukan.',
                    ])->toResponse($request)->setStatusCode(404);
                }

                return response()->view('errors.404', [], 404);
            }
        });
    }

    /**
     * Extract permission name from authorization exception message
     */
    private function extractPermissionFromMessage(string $message): ?string
    {
        // Try to extract permission from common authorization messages
        if (preg_match('/permission[:\s]+([a-z-]+)/i', $message, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
