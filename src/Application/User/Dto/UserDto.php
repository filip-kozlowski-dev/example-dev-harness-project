<?php

declare(strict_types=1);

namespace App\Application\User\Dto;

use App\Domain\User\Entity\User;
use Symfony\Component\Uid\Uuid;

final readonly class UserDto
{
    public function __construct(
        public Uuid $id,
        public string $firstName,
        public string $lastName,
        public string $email,
        public \DateTimeImmutable $createdAt,
        public ?\DateTimeImmutable $updatedAt,
    ) {
    }

    public static function fromEntity(User $user): self
    {
        return new self(
            id: $user->getId(),
            firstName: $user->getFirstName(),
            lastName: $user->getLastName(),
            email: $user->getEmail(),
            createdAt: $user->getCreatedAt(),
            updatedAt: $user->getUpdatedAt(),
        );
    }
}