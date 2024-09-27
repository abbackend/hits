<?php

use App\Http\Controllers\HomeController;
use Hits\Routing\Route;

Route::get('/test', [HomeController::class, 'indexApi']);
