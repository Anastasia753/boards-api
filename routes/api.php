<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\BoardObjectController;
use Illuminate\Support\Facades\Route;

Route::post('/registration', [AuthController::class, 'signup']);
Route::post('/auth', [AuthController::class, 'login']);

Route::get('/boards', [BoardController::class, 'index']);
Route::get('/board/{hash}', [BoardController::class, 'hashLink']);
Route::get('/boards/{board}/objects', [BoardObjectController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/boards', [BoardController::class, 'store']);

    Route::post('/boards/{board}/likes', [BoardController::class, 'like']);
    Route::post('/boards/{board}/dislike', [BoardController::class, 'dislike']);
    Route::get('/boards/user', [BoardController::class, 'boards']);
    Route::get('/boards/access', [BoardController::class, 'boardAccess']);
    Route::post('/boards/{board}/access', [BoardController::class, 'boardAccessStore']);
    Route::delete('/boards/{board}', [BoardController::class, 'destroy']);
    Route::patch('/boards/{board}', [BoardController::class, 'update']);

    Route::post('/boards/{board}/objects', [BoardObjectController::class, 'store']);
    Route::patch('/objects/{object}', [BoardObjectController::class, 'update']);
    Route::delete('/boards/{board}/objects/{object}', [BoardObjectController::class, 'destroy']);

    Route::get('/boards/favorite', [BoardController::class, 'favoriteBoards']);

    Route::get('boards/{board}/access-users', [BoardController::class, 'getBoardUsersAccess']);
    Route::delete('boards/{board}/access/{accessId}', [BoardController::class, 'boardAccessDestroy']);
});
