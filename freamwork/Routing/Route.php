<?php

namespace Hits\Routing;

use Closure;

class Route
{
    protected static array $routes = [];
    public static function get(string $uri, array|Closure $actions): void
    {
        $controller = null;
        $action = $actions;
        if (is_array($actions)) {
            list($controller, $action) = $actions;    
        }

        static::addRoute('get', $uri, $action, $controller);
    }

    public static function post(string $uri, array $actions): void
    {
        $controller = null;
        $action = $actions;
        if (is_array($actions)) {
            list($controller, $action) = $actions;    
        }

        static::addRoute('post', $uri, $action, $controller);
    }

    public static function addRoute(string $method, string $uri, string|Closure $action, ?string $controller): void
    {
        $method = strtoupper($method);
        self::$routes["{$method}|{$uri}"] = [
            'method' => strtoupper($method),
            'controller' => $controller,
            'action' => $action,
            'prefix' => '',
            'middlewares' => []
        ];
    }

    public static function all(): array
    {
        $routes = static::$routes;

        static::$routes = [];
        return $routes;
    }
}