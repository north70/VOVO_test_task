<?php

use App\Http\Middleware\ApiKeyMiddleware;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        health: '/up'
    )
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            if ($request->is('api/*')) {
                return true;
            }

            return $request->expectsJson();
        });

        $exceptions->renderable(function (ModelNotFoundException $e, $request) {
            if ($request->is('api/*')) {
                throw new NotFoundHttpException('Resource not found');
            }
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->is('api/*')) {
                $statusCode = 500;
                $message = 'Internal Server Error';

                if ($e instanceof ValidationException) {
                    $statusCode = 422;
                    $message = 'Validation failed';

                    return response()->json([
                        'message' => $message,
                        'error' => class_basename($e),
                        'errors' => $e->errors(),
                    ], $statusCode);
                }

                if ($e instanceof HttpException) {
                    $statusCode = $e->getStatusCode();
                    $message = $e->getMessage();
                } elseif (method_exists($e, 'getStatusCode')) {
                    $statusCode = $e->getStatusCode();
                    $message = $e->getMessage();
                }

                if (!empty($e->getMessage())) {
                    $message = $e->getMessage();
                }

                return response()->json([
                    'message' => $message,
                    'error' => class_basename($e),
                ], $statusCode);
            }

            return null;
        });
    })->create();
