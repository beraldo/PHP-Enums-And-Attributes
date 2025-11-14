<?php

namespace Requests;

use Attributes\Required;
use Attributes\EnumType;
use Enums\UserType;

class CreateUserRequest
{
    #[Required]
    public string $name;

    #[Required]
    public string $email;

    #[EnumType(UserType::class)]
    public UserType $type;
}
