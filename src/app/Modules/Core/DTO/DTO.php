<?php

namespace App\Modules\Core\DTO;

use ReflectionClass;
use ReflectionProperty;

/**
 * Class BaseDTO
 *
 * To transfer structured data to the service
 *
 * Request -> Controller -> Service -> Handler
 */
abstract class DTO
{
    abstract public function __construct();

    abstract public function toArray(): array;

    protected function checkPropertyForModification(ReflectionProperty $reflectionProperty, $inputProperty)
    {
        return CheckReflectionPropertyForModification::execute($reflectionProperty, $inputProperty);
    }

    protected function getPublicProperties(?array $list = null): array
    {
        return $this->getProperties(ReflectionProperty::IS_PUBLIC, $list);
    }

    protected function getProtectedProperties(?array $list = null): array
    {
        return $this->getProperties(ReflectionProperty::IS_PROTECTED, $list);
    }

    protected function getPrivateProperties(?array $list = null): array
    {
        return $this->getProperties(ReflectionProperty::IS_PRIVATE, $list);
    }

    private function getProperties(int $visibility, ?array $list): array
    {
        $class = new ReflectionClass(static::class);
        $propertiesRaw = $class->getProperties($visibility);

        $properties = [];
        foreach ($propertiesRaw as $property) {
            $name = $property->getName();
            if (is_null($list) || in_array($name, $list)) {
                $value = $this->{$property->getName()};

                $properties[$name] = $value instanceof DTO ? $value->toArray() : $value;
            }
        }

        return $properties;
    }
}

