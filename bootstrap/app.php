<?php

$app = new Hits\Foundation\Application();

$app->add(App\Http\Kernel::class)
    ->addArgument($app)
    ->addArgument(new Hits\Routing\Router);

$app->add(Hits\Handler\ExceptionHandler::class);

return $app;
