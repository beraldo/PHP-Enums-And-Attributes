<?php

require __DIR__ . '/autoload.php';

use Requests\CreateUserRequest;
use Enums\UserType;
use Validators\RequestValidator;

function crateUser(CreateUserRequest $userRequest): void
{
    try {
        RequestValidator::validate($userRequest);
        echo "Ok, valid user!" . PHP_EOL;
    } catch (\Exception $e) {
        echo "Validation failed: " . $e->getMessage() . PHP_EOL;
    }
}

$userRequest1 = new CreateUserRequest();
$userRequest1->name = 'John Doe';
$userRequest1->email = 'john.doe@example.com';
$userRequest1->type = 'editor';

// valid request
crateUser($userRequest1);


$userRequest2 = new CreateUserRequest();
$userRequest2->name = 'Mary Jane';
$userRequest2->email = '';
$userRequest2->type = 'admin';

// will fail because email is required
crateUser($userRequest2);

$userRequest3 = new CreateUserRequest();
$userRequest3->name = 'Josh Smith';
$userRequest3->email = 'my-fake-email';
$userRequest3->type = 'admin';

// will fail because email is invalid
crateUser($userRequest3);

$userRequest4 = new CreateUserRequest();
$userRequest4->name = 'Paul Adams';
$userRequest4->email = 'paul.adams@example.com';
$userRequest4->type = 'manager';

// will fail because type is not a valid enum value
crateUser($userRequest4);

