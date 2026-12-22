<?php

use App\Exceptions\ExceptionRenderer;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException as ValidationValidationException;
use Nette\Schema\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, $request) {
            $className = get_class($e);
            $exceptionRenderer = new ExceptionRenderer();

            if (array_key_exists($className, $exceptionRenderer->handlers)) {
                $handlerMethod = $exceptionRenderer->handlers[$className];

                return $exceptionRenderer->$handlerMethod($e, $request);
            } else {
                // return $exceptionRenderer->handleGeneral($e, $request);
            }

            $index = strrpos($className, '\\');

            return response()->json([
                'errors' => [
                    [
                        'status' => '0',
                        'type' => substr($className, $index + 1),
                        'message' => $e->getMessage(),
                        'source' => $e->getFile() . ':' . $e->getLine(),
                    ]
                ]
            ], 500);
        });
    })->create();
