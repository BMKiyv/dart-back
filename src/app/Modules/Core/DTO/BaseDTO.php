<?php

namespace App\Modules\Core\DTO;

use ReflectionClass;

abstract class BaseDTO extends DTO
{
    public function __construct(array $parameters = [])
    {
        $class = new ReflectionClass(static::class);
        $isSmartDTO = ($this instanceof SmartDTO);
        $properties = $class->getProperties();
        foreach ($properties as $reflectionProperty){
            $property = $reflectionProperty->getName();
            try {
                if($isSmartDTO) {
                    $parameters[$property] = $this->checkPropertyForModification($reflectionProperty, $parameters[$property]);
                }
                $this->{$property} = $parameters[$property] ?? null;
            }  catch (\TypeError | \ErrorException $exception) {
                $this->{$property} = $class->getDefaultProperties()[$property] ?? null;
            }
        }
    }

    /**
     * @param  array  $data
     *
     * @return DTO
     */
    public static function fromArray(array $data = []): DTO
    {
        return new static($data);
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}

