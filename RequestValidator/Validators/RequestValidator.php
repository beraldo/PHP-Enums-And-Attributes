<?php

namespace Validators;

use Attributes\EnumType;
use Attributes\Required;
use ReflectionObject;
use ReflectionProperty;
use Exception;

class RequestValidator
{
    public static function validate(object $object): void
    {
        $reflection = new ReflectionObject($object);

        foreach ($reflection->getProperties() as $property) {
            $value = $property->getValue($object);

            // Validate Required fields
            if (self::hasAttribute($property, Required::class) && empty($value)) {
                throw new Exception("The '{$property->getName()}' field is required.");
            }

            // Validate Enum type
            $enumAttr = self::getAttributeInstance($property, EnumType::class);
            if ($enumAttr) {
                $enumClass = $enumAttr->enumClass;

                if (!$value instanceof $enumClass) {
                    throw new Exception("The '{$property->getName()}' field must be a valid Enum of {$enumClass}.");
                }
            }
        }
    }

    private static function hasAttribute(ReflectionProperty $property, string $attr): bool
    {
        return !empty($property->getAttributes($attr));
    }

    private static function getAttributeInstance(ReflectionProperty $property, string $attr): ?object
    {
        $attributes = $property->getAttributes($attr);
        return $attributes ? $attributes[0]->newInstance() : null;
    }
}
