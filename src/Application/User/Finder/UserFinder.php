<?php

declare(strict_types=1);

namespace App\Application\User\Finder;

use App\Application\User\Dto\UserDto;
use App\Domain\User\Exception\UserNotFoundException;
use App\Domain\User\Repository\UserRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class UserFinder
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {
    }

    public function getById(Uuid $id): UserDto
    {
        $user = $this->userRepository->findById($id);

        if (null === $user) {
            throw new UserNotFoundException();
        }

        return UserDto::fromEntity($user);
    }

    /** @return UserDto[] */
    public function getAll(): array
    {
        return array_map(UserDto::fromEntity(...), $this->userRepository->findAll());
    }
}
