<?php

namespace Hits\Http;

use Closure;
use Hits\Foundation\Application;
use Hits\Routing\Router;
use Hits\Routing\RouteRegistrar;
use LogicException;
use ReflectionClass;
use ReflectionFunction;
use ReflectionMethod;

abstract class Kernel
{
    protected array $routes = [];
    protected ?string $controller = null;
    protected string|Closure|null $action = null;
    protected Request|null $request = null;
    protected array $middlewares = [];
    protected array $wildcards = [];

    public function __construct(protected Application $application, protected Router $router)
    {
        $this->register();
        $this->router->register($this->routes);
    }

    public abstract function register(): void;

    public function handle(Request $request): self
    {
        $this->request = $request;
        if (!$this->router->isRequestExists($request)) {
            throw new LogicException('This url is not registered!');
        }

        $route = $this->router->getRoute($request);
        $this->controller = $route['controller'];
        $this->action = $route['action'];
        $this->middlewares = $route['middlewares'];
        $this->wildcards = $route['wildcards'] ?? [];

        return $this;
    }

    public function send()
    {
        $response = $this->handleMiddlewares($this->request);
        return $response->build();
    }

    private function handleMiddlewares(Request $request): Response
    {
        $controller = $this->controller;
        $action = $this->action;
        $arguments = $this->handleMethodParams($action, $controller);

        $next = function ($request) use ($controller, $action, $arguments) {
            return $this->callControllerAction($controller, $action, $arguments);
        };

        foreach (array_reverse($this->middlewares) as $middleware) {
            $next = function ($request) use ($middleware, $next) {
                return $middleware->handle($request, $next);
            };
        }

        return $next($request);
    }

    private function callControllerAction(?string $controller, string|callable $action, array $arguments): Response
    {
        if (is_callable($action)) {
            $response = $action(...$arguments);

            if (!$response instanceof Response) {
                $response = new Response($response);
            }
        } else {
            $response = $this->handleClassParams($controller)->$action(...$arguments);
        }

        return $response;
    }

    private function handleClassParams(string $class)
    {
        if ($this->application->has($class)) {
            return $this->application->make($class);
        }

        $reflection = new ReflectionClass($class);
        $constructor = $reflection->getConstructor();
        if ($constructor) {
            $params = [];
            foreach ($constructor->getParameters() as $param) {
                if ($param->isOptional()) {
                    $params[] = $param->getDefaultValue();
                    continue;
                }

                $type = $param->getType();
                $typeName = $type ? $type->getName() : null;
                if (is_null($typeName)) {
                    $params[] = null;
                    continue;
                }

                if (!$type->isBuiltin()) {
                    $params[] = $this->handleClassParams($typeName);
                    continue;
                }

                throw new LogicException("This type is not supported!");
            }

            return new $class(...$params);
        }

        return new $class();
    }

    private function handleMethodParams(string|callable $action, ?string $controller = null): array
    {
        if (is_callable($action)) {
            $reflection = new ReflectionFunction($action);
        } else {
            $reflection = new ReflectionMethod($controller, $action);
        }

        $params = [];
        foreach ($reflection->getParameters() as $param) {
            if (in_array($param->getName(), array_keys($this->wildcards))) {
                $params[] = $this->wildcards[$param->getName()];
                continue;
            }

            if ($param->isOptional()) {
                $params[] = $param->getDefaultValue();
                continue;
            }

            $type = $param->getType();
            $typeName = $type ? $type->getName() : null;
            if (is_null($typeName)) {
                $params[] = null;
                continue;
            }

            if (!$type->isBuiltin()) {
                $params[] = $this->handleClassParams($typeName);
                continue;
            }

            throw new LogicException("This type is not supported!");
        }

        return $params;
    }

    protected function addRoute(RouteRegistrar $routeRegistrar): void
    {
        $this->routes[] = [
            'path' => $routeRegistrar->routeFile,
            'prefix' => $routeRegistrar->prefix,
            'middlewares' => $routeRegistrar->middlewares
        ];
    }
}
