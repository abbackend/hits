<?php

namespace Hits\Routing;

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
            $key = str_replace($value['method'] .'|', '', $key);
            $key = "{$value['method']}|/{$prefix}{$key}";
            $newRoutes[$key] = array_merge($value, [
                'prefix' => $prefix
            ]);
        }

        return $newRoutes;
    }

    private function handleMiddleware(array $middlewares, array &$routes)
    {

    }

    public function isRequestExists(Request $request): bool
    {
        $key = $this->getAccessKey($request);
        return isset($this->routes[$key]);
    }

    private function getAccessKey(Request $request): string
    {
        return $request->getMethod() .'|'. $request->getUri();
    }

    public function getControllerAction(Request $request): array
    {
        $route = $this->routes[$this->getAccessKey($request)];
        return [$route['controller'], $route['action']];
    }
}