<?php

namespace Hits\Http;

use Closure;

abstract class Middleware
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * 
     * @return Response
     */
    public abstract function handle(Request $request, Closure $next): Response;
}
