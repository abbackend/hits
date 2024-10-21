<?php

namespace Hits\Routing;

use Closure;

class Route
{
    protected static array $routes = [];
    protected static string $currentPrefix = '';
    protected static string $activeKey = '';

    public static function prefix(string $prefix, Closure $items)
    {
        if ($prefix !== '' && $prefix[0] !== '/') {
            $prefix = '/' . $prefix;
        }

        $previousPrefix = static::$currentPrefix;
        static::$currentPrefix .= $prefix;

        $items();

        static::$currentPrefix = $previousPrefix;
    }

    public function middlewares(array $middlewares): void
    {
        $route = static::$routes[static::$activeKey];
        static::$routes[static::$activeKey]['middlewares'] = array_merge(
            $route['middlewares'],
            array_map(fn($middleware) => new $middleware, $middlewares)
        );
    }

    public static function get(string $uri, array|Closure $actions): self
    {
        $controller = null;
        $action = $actions;
        if (is_array($actions)) {
            list($controller, $action) = $actions;
        }

        return static::addRoute('get', rtrim(static::$currentPrefix . $uri, '/'), $action, $controller);
    }

    public static function post(string $uri, array $actions): self
    {
        $controller = null;
        $action = $actions;
        if (is_array($actions)) {
            list($controller, $action) = $actions;
        }

        return static::addRoute('post', rtrim(static::$currentPrefix . $uri, '/'), $action, $controller);
    }

    public static function put(string $uri, array|Closure $actions): self
    {
        $controller = null;
        $action = $actions;
        if (is_array($actions)) {
            list($controller, $action) = $actions;
        }

        return static::addRoute('put', rtrim(static::$currentPrefix . $uri, '/'), $action, $controller);
    }

    public static function delete(string $uri, array|Closure $actions): self
    {
        $controller = null;
        $action = $actions;
        if (is_array($actions)) {
            list($controller, $action) = $actions;
        }

        return static::addRoute('delete', rtrim(static::$currentPrefix . $uri, '/'), $action, $controller);
    }

    public static function addRoute(string $method, string $uri, string|Closure $action, ?string $controller): self
    {
        $self = new self;
        $method = strtoupper($method);
        static::$activeKey = "{$method}|{$uri}";
        self::$routes[static::$activeKey] = [
            'method' => strtoupper($method),
            'controller' => $controller,
            'action' => $action,
            'prefix' => static::$currentPrefix,
            'middlewares' => []
        ];

        return $self;
    }

    public static function all(): array
    {
        $routes = static::$routes;

        static::$routes = [];
        return $routes;
    }
}
