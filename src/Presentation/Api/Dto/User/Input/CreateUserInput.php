<?php

declare(strict_types=1);

namespace App\Presentation\Api\Dto\User\Input;

use App\Application\User\UseCase\Command\CreateUser\CreateUserCommand;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

final class CreateUserInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 64)]
    public string $firstName = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 128)]
    public string $lastName = '';

    #[Assert\NotBlank]
    #[Assert\Email]
    #[Assert\Length(max: 255)]
    public string $email = '';

    public function createCommand(): CreateUserCommand
    {
        return new CreateUserCommand(
            id: Uuid::v7(),
            firstName: $this->firstName,
            lastName: $this->lastName,
            email: $this->email,
        );
    }
}
