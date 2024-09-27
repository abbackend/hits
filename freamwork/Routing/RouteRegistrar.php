<?php

namespace Hits\Routing;

class RouteRegistrar
{
    public string $prefix = '';
    public ?string $routeFile = null;
    public array $middlewares = [];

    public static function routePath(string $path): self
    {
        $instance = new static;
        $instance->routeFile = $path;
        return $instance;
    }

    public function prefix(string $prefix): self
    {
        $this->prefix = $prefix;
        return $this;
    }

    public function middlewares(array $middlewares): self
    {
        $this->middlewares = $middlewares;
        return $this;
    }
}
