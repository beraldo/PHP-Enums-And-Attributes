<?php

require_once __DIR__ . '/autoload.php';

use Models\Dish;
use Services\DishValidator;

function validateDish(string $name, Dish $dish): void {
    try {
        DishValidator::validate($dish);
        echo "✅ {$name}: has protein, carb, and fat." . PHP_EOL;
    } catch (Exception $e) {
        echo "❌ {$name}: " . $e->getMessage() . PHP_EOL;
    }
}

$dishes = [
    'Classic Lentil Bowl' => new Dish([
        new Foods\Lentils(),   // Protein
        new Foods\Rice(),      // Carb
        new Foods\Avocado(),   // Fat
    ]),
    'Mediterranean Power Plate' => new Dish([
        new Foods\Chickpeas(),    // Protein
        new Foods\Quinoa(),       // Carb
        new Foods\Tahini(),       // Fat
    ]),
    'Sweet Harvest Bowl' => new Dish([
        new Foods\BlackBeans(),   // Protein
        new Foods\SweetPotato(),  // Carb
        new Foods\Almonds(),      // Fat
    ]),
    'Power Protein dish' => new Dish([
        new Foods\BlackBeans(),   // Protein
        new Foods\Lentils(),      // Protein
        new Foods\Tofu(),         // Protein
        new Foods\SweetPotato(),  // Carb
        new Foods\Almonds(),      // Fat
    ]),
    'Missing Carb Combo' => new Dish([
        new Foods\Lentils(),
        new Foods\Avocado(),
        new Foods\Almonds(),
    ]),
    'Missing Fat Combo' => new Dish([
        new Foods\Chickpeas(),
        new Foods\Quinoa(),
        new Foods\Rice(),
    ]),
    'Protein-Only Feast' => new Dish([
        new Foods\Chickpeas(),
        new Foods\BlackBeans(),
        new Foods\Lentils(),
    ]),
];

foreach ($dishes as $name => $dish) {
    validateDish($name, $dish);
}
