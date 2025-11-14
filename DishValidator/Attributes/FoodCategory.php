<?php

namespace Attributes;

use Attribute;
use Enums\Category;

#[Attribute(Attribute::TARGET_CLASS)]
class FoodCategory
{
    public function __construct(public Category $category)
    {}
}
