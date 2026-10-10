<?php

namespace App\Exceptions;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ExceptionRenderer
{
    private array $errors = [];
    public array $handlers = [
        ValidationException::class => 'handleValidation',
        ModelNotFoundException::class => 'handleModelNotFound',
        NotFoundHttpException::class => 'handleNotFoundHttp',
    ];

    public function handleValidation(ValidationException $e, Request $request)
    {
        foreach ($e->errors() as $key => $value) {
            foreach ($value as $errorMessage) {
                $this->errors[] = [
                    'status' => 422,
                    // 'type' => 'ValidationException',
                    'message' => $errorMessage,
                    'source' => $key,
                ];
            }
        }

        return ['errors' => $this->errors];
    }

    public function handleModelNotFound(ModelNotFoundException $e, Request $request)
    {
        return [
            'errors' => [
                'status' => 404,
                // 'type' => 'ModelNotFoundException',
                'message' => 'The requested resource was not found.',
                'source' => $e->getModel() . ' with ID ' . implode(', ', $e->getIds()) . ' not found.',
            ]
        ];
    }
    public function handleNotFoundHttp(NotFoundHttpException $e, Request $request)
    {
        return [
            'errors' => [
                'status' => 404,
                // 'type' => 'NotFoundHttpException',
                'message' => 'The requested resource was not found.',
                'source' => $e->getMessage(),
            ]
        ];
    }

    public function handleGeneral(Throwable $e, Request $request)
    {
        return response()->json([
            'status' => '0',
            'type' => 'ServerException',
            'message' => config('app.debug') ? $e->getMessage() : 'Ошибка сервера.',
        ], 500);
    }
}
