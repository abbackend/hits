<?php

use App\Http\Controllers\HomeController;
use App\Http\Middlewares\DummyMiddleware;
use Hits\Routing\Route;

Route::get('/call', function () {
    return 'testing';
});
Route::get('/home', [HomeController::class, 'index'])->middlewares([
    DummyMiddleware::class
]);
