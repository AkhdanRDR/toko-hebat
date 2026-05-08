<?php

use App\Helpers\BaseResponse;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            if (!$request->is('api/*')) {
                return null;
            }
            if (str_contains($e->getMessage(), 'Route [login] not defined')) {
                return BaseResponse::Error('Akses ditolak. Silakan masukkan token Anda.', null, Response::HTTP_UNAUTHORIZED);
            }


            // Custom API error responses
            switch (true) {
                case $e instanceof ModelNotFoundException:
                    return BaseResponse::Error('Model tidak ditemukan.', null, Response::HTTP_NOT_FOUND);
                case $e instanceof NotFoundHttpException:
                    return BaseResponse::Error('Sumber tidak ditemukan', null, Response::HTTP_NOT_FOUND);

                case $e instanceof ValidationException:
                    return BaseResponse::Error('Validasi gagal.', $e->errors(), Response::HTTP_UNPROCESSABLE_ENTITY);

                case $e instanceof AuthenticationException:
                    return BaseResponse::Error('Akses tidak sah.', null, Response::HTTP_UNAUTHORIZED);

                case $e instanceof AuthorizationException:
                    return BaseResponse::Error('Anda tidak memiliki izin untuk melakukan tindakan ini.', null, Response::HTTP_FORBIDDEN);

                case $e instanceof TooManyRequestsHttpException:
                case $e instanceof ThrottleRequestsException:
                    return BaseResponse::Error('Terlalu banyak permintaan, harap perlambat.', null, Response::HTTP_TOO_MANY_REQUESTS);

                case $e instanceof QueryException:
                    return BaseResponse::Error('Terjadi kesalahan database.', null, Response::HTTP_INTERNAL_SERVER_ERROR);

                case $e instanceof HttpException:
                    $status = $e->getStatusCode();
                    $message = match ($status) {
                        Response::HTTP_NOT_FOUND => 'Sumber tidak ditemukan.',
                        Response::HTTP_UNAUTHORIZED => 'Akses tidak sah.',
                        Response::HTTP_FORBIDDEN => 'Anda tidak memiliki izin untuk melakukan tindakan ini.',
                        Response::HTTP_INTERNAL_SERVER_ERROR => 'Terjadi kesalahan server.',
                        Response::HTTP_BAD_REQUEST => 'Permintaan tidak valid.',
                        Response::HTTP_UNPROCESSABLE_ENTITY => 'Entitas tidak dapat diproses.',
                        Response::HTTP_METHOD_NOT_ALLOWED => 'Metode tidak diizinkan.',
                        Response::HTTP_NOT_ACCEPTABLE => 'Tidak dapat diterima.',
                        Response::HTTP_CONFLICT => 'Konflik.',
                        Response::HTTP_PRECONDITION_FAILED => 'Prasyarat Gagal.',
                        Response::HTTP_UNSUPPORTED_MEDIA_TYPE => 'Tipe Media Tidak Didukung.',
                        default => 'Kesalahan Tidak Dikenal.',
                    };

                    return BaseResponse::Error($message, null, $status);

                case $e instanceof RuntimeException:
                    return BaseResponse::Error('Terjadi kesalahan runtime.', null, Response::HTTP_INTERNAL_SERVER_ERROR);

                default:
                    $status = $e instanceof HttpException
                        ? $e->getStatusCode()
                        : Response::HTTP_INTERNAL_SERVER_ERROR;

                    return BaseResponse::Error(
                        $e->getMessage() ?: 'Terjadi kesalahan yang tidak diketahui',
                        null,
                        $status
                    );
            }
        });
    })->create();
