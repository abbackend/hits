<?php

namespace Hits\Http;

use Closure;
use Hits\Foundation\Application;
use Hits\Foundation\Controller;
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
    protected array $arguments = [];

    public function __construct(protected Application $application, protected Router $router) 
    {
        $this->register();
        $this->router->register($this->routes);
    }

    public abstract function register(): void;

    public function handle(Request $request): self
    {
        if (!$this->router->isRequestExists($request)) {
            throw new LogicException('This url is not registered!');
        }

        list($this->controller, $this->action) = $this->router->getControllerAction($request);
        $this->handleMethodParams();

        return $this;
    }

    public function send()
    {
        $action = $this->action;
        if (is_callable($action)) {
            $response = $action(...$this->arguments);

            if (!$response instanceof Response) {
                $response = new Response($response);
            }
        } else {
            $response = $this->handleClassPrams($this->controller)->$action(...$this->arguments);
        }

        return $response->build();
    }

    private function handleMethodParams()
    {
        if (is_callable($this->action)) {
            $reflection = new ReflectionFunction($this->action);
        } else {
            $reflection = new ReflectionMethod($this->controller, $this->action);
        }

        $params = [];
        foreach ($reflection->getParameters() as $param) {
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
                $params[] = $this->handleClassPrams($typeName);
                continue;
            }
            
            throw new LogicException("This type is not supported!");
        }

        $this->arguments = $params;
    }

    private function handleClassPrams(string $class)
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
                    $params[] = $this->handleClassPrams($typeName);
                    continue;
                }
                
                throw new LogicException("This type is not supported!");
            }

            return new $class(...$params);
        }

        return new $class();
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