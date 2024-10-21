<?php

namespace Hits\Foundation;

use ReflectionClass;

abstract class Model
{
    use Accessors;

    public function __toArray(): array
    {
        $reflect = new ReflectionClass($this);
        $properties = $reflect->getProperties();
        $output = [];
        foreach ($properties as $property) {
            $property = $property->getName();
            $getter = 'get' . ucfirst($property);
            $output[$property] = $this->$getter();
        }

        return $output;
    }
}
