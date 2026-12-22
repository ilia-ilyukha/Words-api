<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\V1\AuthorTicketsController;
use App\Http\Controllers\Api\V1\TicketController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\SentenceController;

// use App\Http\Controllers\Api\V1\WordController;
use App\Http\Controllers\Api\V1\Admin\WordController;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('tickets', TicketController::class)->except(['update']);
    Route::put('tickets/{ticket}', [TicketController::class, 'replace']);
    Route::patch('tickets/{ticket}', [TicketController::class, 'update']);

    Route::apiResource('authors', AuthorsController::class);
    Route::apiResource('authors.tickets', AuthorTicketsController::class);
    Route::put('authors/{author}/tickets/{ticket}', [AuthorTicketsController::class, 'update']);
    Route::patch('authors/{author}/tickets/{ticket}', [AuthorTicketsController::class, 'replace']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::patch('words/{word}', [WordController::class, 'update']);
    Route::group(['prefix' => 'admin'], function () {
        Route::group(['prefix' => 'words'], function () {
            // Route::get('/', [WordController::class, 'index']);
            // Route::post('/', [WordController::class, 'store'])->name('words.store');;

            Route::get('/capitals', [WordController::class, 'getCapitals']);
            Route::get('/levels', [WordController::class, 'getLevels']);
            // Route::get('/{id}', [WordController::class, 'show']);

            // Route::apiResource('sentences', SentenceController::class);

        });
    });
});
