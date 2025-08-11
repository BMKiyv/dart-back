<?php

namespace App\Modules\Core\DTO;

use ReflectionClass;

/**
 * Usually used to update the model.
 * Returns only those properties that have been passed.
 */
abstract class BaseModifiedDTO extends DTO
{
    protected array $installedProperties = [];

    public function __construct(array $parameters = [])
    {
        $this->installedProperties = array_keys($parameters);

        $class = new ReflectionClass(static::class);
        $isSmartDTO = ($this instanceof SmartDTO);

        foreach ($this->installedProperties as $property){
            if($class->hasProperty($property)) {
                if($isSmartDTO) {
                    $parameters[$property] = $this->checkPropertyForModification($class->getProperty($property), $parameters[$property]);
                }

                $this->{$property} = $parameters[$property];
            }
        }
    }

    /**
     * @param  array  $data
     *
     * @return DTO
     */
    public static function fromArray(array $data): DTO
    {
        return new static($data);
    }

    public function toArray(): array
    {
        $data = get_object_vars($this);

        unset($data['installedProperties']);

        return $data;
    }
}

