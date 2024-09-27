<?php

namespace App\Http\Middlewares;

use Closure;
use Hits\Http\Middleware;
use Hits\Http\Request;
use Hits\Http\Response;

class LoggingMiddleware extends Middleware
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * 
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }
}
