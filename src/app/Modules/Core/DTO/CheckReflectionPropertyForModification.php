<?php

namespace App\Modules\Core\DTO;

use Carbon\Carbon;
use ReflectionProperty;

final class CheckReflectionPropertyForModification
{
    public static function execute(ReflectionProperty $reflectionProperty, $inputProperty)
    {
        if (preg_match('/@var\s+([^\s]+)/', $reflectionProperty->getDocComment(), $matches)) {
            list(, $type) = $matches;
            $mode = str_replace('[]', '', $type);

            if(self::checkIsExistsWordInString($mode, 'DTO')) {
                $inputProperty = self::buildDTOs($mode, $inputProperty);
            } elseif (self::checkIsExistsWordInString($mode, 'Carbon')) {
                $inputProperty = self::buildCarbonFromString($inputProperty);
            }
        }

        return $inputProperty;
    }

    private static function checkIsExistsWordInString(string $source, string $search): bool
    {
        return strpos($source, $search) !== false;
    }

    private static function buildDTOs(string $namespaceOfDTO, $rawData): array
    {
        $theDTOs = [];
        foreach ($rawData as $properties) {
            $theDTOs[] = $namespaceOfDTO::fromArray($properties);
        }

        return $theDTOs;
    }

    private static function buildCarbonFromString(string $date): Carbon
    {
        return Carbon::parse($date);
    }
}
