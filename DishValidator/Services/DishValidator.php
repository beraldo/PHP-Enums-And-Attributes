<?php

namespace Services;

use ReflectionClass;
use Attributes\FoodCategory;
use Enums\Category;
use Exception;
use Models\Dish;

class DishValidator
{
    public static function validate(Dish $dish): void
    {
        $categoriesFound = [];

        foreach ($dish->items as $item) {
            $reflection = new ReflectionClass($item);

            $attribute = $reflection->getAttributes(FoodCategory::class)[0] ?? null;
            if (!$attribute) {
                throw new Exception("The " . $reflection->getShortName() . " item does not have a defined category.");
            }

            /** @var FoodCategory $instance */
            $instance = $attribute->newInstance();
            $categoriesFound[] = $instance->category;
        }

        // Check if all required categories are present
        foreach (Category::cases() as $required) {
            if (!in_array($required, $categoriesFound, true)) {
                throw new Exception("The dish is incomplete: missing an item of type {$required->value}.");
            }
        }
    }
}
