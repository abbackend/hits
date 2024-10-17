<?php

use App\Http\Controllers\HomeController;
use App\Http\Middlewares\DummyMiddleware;
use Hits\Routing\Route;

Route::get('/call', function () {
    return 'testing';
});
Route::prefix('test', function () {
    Route::get('/', [HomeController::class, 'index'])->middlewares([
        DummyMiddleware::class
    ]);
    Route::post('/', [HomeController::class, 'indexPost']);
});
