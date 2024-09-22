<?php

use App\Http\Controllers\HomeController;
use Hits\Routing\Route;

// Route::get('/call', function () {
//     return 'testing';
// });
Route::get('/test', [HomeController::class, 'index']);
Route::post('/test', [HomeController::class, 'indexPost']);