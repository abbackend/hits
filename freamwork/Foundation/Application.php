<?php

namespace Hits\Foundation;

use Hits\Http\Request;
use LogicException;

class Application
{
    protected array $classes = [];
    protected array $sharedClasses = [];
    protected static ?string $activeInstance = null;

    public function add(string $class): self
    {
        $this->flush();
        $this->classes[$class] = [];

        static::$activeInstance = $class;
        return $this;
    }

    public function attach(object $class): self
    {
        $this->sharedClasses[$class::class] = $class;
        return $this;
    }

    private function flush(): self
    {
        static::$activeInstance = null;
        return $this;
    }

    public function addArgument(mixed $args): self
    {
        if (!static::$activeInstance) {
            throw new LogicException('Application instance is not active.');
        }

        $this->classes[static::$activeInstance][] = $args;
        return $this;
    }

    public function has(string $class): bool
    {
        return isset($this->classes[$class]) || isset($this->sharedClasses[$class]);
    }

    public function make(string $class): object
    {
        if (!$this->has($class)) {
            throw new LogicException("Provided class '{$class}' is not registered!");
        }

        if (isset($this->sharedClasses[$class])) {
            return $this->sharedClasses[$class];
        }

        return new $class(...$this->classes[$class]);
    }
}
