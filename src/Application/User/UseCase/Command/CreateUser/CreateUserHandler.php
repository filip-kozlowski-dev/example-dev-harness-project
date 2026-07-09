<?php

declare(strict_types=1);

namespace App\Application\User\UseCase\Command\CreateUser;

use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CreateUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(CreateUserCommand $command): void
    {
        $existing = $this->userRepository->findByEmail($command->email);

        if (null !== $existing) {
            throw new \DomainException(sprintf('User with email "%s" already exists.', $command->email));
        }

        $user = new User(
            id: $command->id,
            firstName: $command->firstName,
            lastName: $command->lastName,
            email: $command->email,
        );

        $this->userRepository->save($user);

        $this->logger->info('User created.', ['userId' => $command->id->toRfc4122()]);
    }
}
