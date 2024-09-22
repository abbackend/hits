<?php

namespace Hits\Handler;

use ErrorException;
use Exception;
use Hits\Http\Response;

class ExceptionHandler
{
    public function __construct()
    {
        set_exception_handler([$this, 'handleExeption']); 
        set_error_handler([$this, 'handleError']);
        register_shutdown_function([$this, 'handleShutdown']);
    }

    public function handleExeption($exception)
    {
        error_log($exception);
        $response = new Response([
            'message' => 'An error occurred!',
            'error' => $exception->getMessage(),
            'trace' => $exception->getTrace()
        ], 500);

        $response->build();
    }

    public function handleError($errno, $errstr, $errfile, $errline)
    {
        throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
    }

    public function handleShutdown()
    {
        $error = error_get_last();
        if ($error) {
            $this->handleError($error['type'], $error['message'], $error['file'], $error['line']);
        }
    }
}
