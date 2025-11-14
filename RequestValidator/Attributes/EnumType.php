<?php

namespace Attributes;

use Attribute;

#[Attribute]
class EnumType
{
    public function __construct(public string $enumClass)
    {}
}
