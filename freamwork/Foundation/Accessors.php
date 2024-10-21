<?php

namespace Hits\Foundation;

use Exception;

trait Accessors
{
    public function __call(string $name, array $arguments): mixed
    {
        // Handle setter
        if (strpos($name, 'set') === 0) {
            $property = lcfirst(str_replace('set', '', $name));
            if (!property_exists($this, $property)) {
                throw new Exception("Property $property does not exist.");
            }

            $this->$property = $arguments[0];
            return $this;
        }

        // Handle getter
        if (strpos($name, 'get') === 0) {
            $property = lcfirst(str_replace('get', '', $name));
            if (!property_exists($this, $property)) {
                throw new Exception("Property $property does not exist.");
            }

            return $this->$property;
        }

        // Call the actual method if it exists
        if (method_exists($this, $name)) {
            return call_user_func_array([$this, $name], $arguments);
        }

        throw new Exception("Method $name does not exist.");
    }
}
