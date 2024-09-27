<?php

use App\Http\Kernel;
use Hits\Handler\ExceptionHandler;
use Hits\Http\Request;

define('LARAVEL_START', microtime(true));
define('BASE_DIR', __DIR__ . '/../');

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| this application. We just need to utilize it! We'll simply require it
| into the script here so we don't need to manually load our classes.
|
*/

require __DIR__ . '/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request using
| the application's HTTP kernel. Then, we will send the response back
| to this client's browser, allowing them to enjoy our application.
|
*/

$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->attach(Request::capture());
$exceptionHandler = $app->make(ExceptionHandler::class);
$kernel = $app->make(Kernel::class);

$kernel->handle($app->make(Request::class))->send();
