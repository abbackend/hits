<?php

namespace Hits\Routing;

use ErrorException;
use Hits\Http\Request;

class Router
{
    protected array $routes = [];

    public function register(array $routes): void
    {
        foreach ($routes as $route) {
            require_once constant('BASE_DIR') . $route['path'];
            $finelRoutes = Route::all();
            if (!empty($route['prefix'])) {
                $finelRoutes = $this->handlePrefix($route['prefix'], $finelRoutes);
            }

            if (!empty($route['middlewares'])) {
                $this->handleMiddleware($route['middlewares'], $finelRoutes);
            }

            $this->routes = [...$this->routes, ...$finelRoutes];
        }
    }

    private function handlePrefix(string $prefix, array $routes): array
    {
        $newRoutes = [];
        foreach ($routes as $key => $value) {
            $key = str_replace($value['method'] . '|', '', $key);
            $key = "{$value['method']}|/{$prefix}{$key}";
            $newRoutes[$key] = array_merge($value, [
                'prefix' => $prefix . $value['prefix']
            ]);
        }

        return $newRoutes;
    }

    private function handleMiddleware(array $middlewares, array &$routes): void
    {
        foreach ($routes as $key => $route) {
            $routes[$key]['middlewares'] = array_merge(
                array_map(function ($middleware) {
                    return new $middleware;
                }, $middlewares),
                $route['middlewares'] ?? []
            );
        }
    }

    private function splitRouteWithWildCards(): array
    {
        $pattern = '/\{.*?\}/';
        return [
            array_filter(array_keys($this->routes), function ($string) use ($pattern) {
                return !preg_match($pattern, $string);
            }),
            array_filter(array_keys($this->routes), function ($string) use ($pattern) {
                return preg_match($pattern, $string);
            })
        ];
    }

    private function wildcardToRegex(string $route): string
    {
        $route = preg_replace(
            '/\{.*?\}/',
            '([^\/]+)',
            preg_quote($route, '/')
        );
        return '/^' . str_replace('\\/\\', '\\/', $route) . '$/';
    }

    public function isRequestExists(Request $request): bool
    {
        list($routes, $wildCardRoutes) = $this->splitRouteWithWildCards();
        $key = $this->getAccessKey($request);
        $exists = in_array($key, $routes);
        if ($exists) return true;

        // Wild card check
        foreach ($wildCardRoutes as $route) {
            $regex = $this->wildcardToRegex($route);
            if (preg_match($regex, $key, $matches)) {
                return true;
            }
        }

        return false;
    }

    private function getAccessKey(Request $request): string
    {
        return $request->getMethod() . '|' . $request->getUri();
    }

    public function getRoute(Request $request): array
    {
        list($routes, $wildCardRoutes) = $this->splitRouteWithWildCards();
        $key = $this->getAccessKey($request);
        $exists = in_array($key, $routes);
        if ($exists) return $this->routes[$key];

        // Wild card check
        foreach ($wildCardRoutes as $routeKey) {
            $regex = $this->wildcardToRegex($routeKey);
            if (preg_match($regex, $key, $matches)) {
                $route = $this->routes[$routeKey];
                preg_match_all('/\{(\w+)\}/', $routeKey, $keyMatches);
                $keys = $keyMatches[1];
                $route['wildcards'] = [];
                for ($i = 1; $i < count($matches); $i++) {
                    $route['wildcards'][$keys[$i - 1]] = $matches[$i];
                }

                return $route;
            }
        }

        throw new ErrorException('Route not found', 404);
    }
}
