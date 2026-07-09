<?php

declare(strict_types=1);

namespace App\Application\User\UseCase\Command\CreateUser;

use Symfony\Component\Uid\Uuid;

final readonly class CreateUserCommand
{
    public function __construct(
        public Uuid $id,
        public string $firstName,
        public string $lastName,
        public string $email,
    ) {
    }
}
