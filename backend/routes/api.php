<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketsController;
use App\Http\Controllers\TicketReplyController;
use Illuminate\Http\Request;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/tickets', [TicketsController::class, 'index']);
    Route::get('/tickets/{id}', [TicketsController::class, 'show']);

    Route::get('/tickets/{ticketId}/replies', [TicketReplyController::class, 'index']);
    Route::post('/tickets/{ticketId}/replies', [TicketReplyController::class, 'store']);
    Route::put('/replies/{id}', [TicketReplyController::class, 'update']);
    Route::delete('/replies/{id}', [TicketReplyController::class, 'destroy']);
      Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });



    Route::middleware('client')->group(function () {
        Route::post('/tickets', [TicketsController::class, 'store']);
        Route::post('/projects', [ProjectController::class, 'store']);
        Route::delete('/tickets/{id}', [TicketsController::class, 'destroy']);
    });

    Route::middleware('support')->group(function () {
         Route::put('/tickets/{id}/status', [TicketsController::class, 'updateStatus']);
    });
});


