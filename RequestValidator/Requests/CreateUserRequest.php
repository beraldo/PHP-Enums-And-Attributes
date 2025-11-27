<?php

namespace Requests;

use Attributes\Email;
use Attributes\EnumType;
use Attributes\Required;
use Enums\UserType;

class CreateUserRequest
{
    #[Required]
    public string $name;

    #[Required]
    #[Email]
    public string $email;

    #[EnumType(UserType::class)]
    public string $type;
}
