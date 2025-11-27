<?php

namespace Validators;

use Attributes\Email;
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

            // Validate Email fields
            if (self::hasAttribute($property, Email::class) && filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
                throw new Exception("The '{$property->getName()}' field is an invalid email.");
            }

            // Validate Enum type
            $enumAttr = self::getAttributeInstance($property, EnumType::class);
            if ($enumAttr) {
                $enumClass = $enumAttr->enumClass;
                $possibleValues = array_column($enumClass::cases(), 'value');

                if (!in_array($value, $possibleValues)) {
                    throw new Exception("The '{$property->getName()}' field has an invalid Enum value.");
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
