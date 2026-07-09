<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Repository;

use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Uid\Uuid;

final readonly class UserRepository implements UserRepositoryInterface
{
    private EntityRepository $repository;

    public function __construct(private EntityManagerInterface $entityManager)
    {
        $this->repository = $this->entityManager->getRepository(User::class);
    }

    #[\Override]
    public function save(User $user): void
    {
        $this->entityManager->persist($user);
    }

    #[\Override]
    public function findById(Uuid $id): ?User
    {
        return $this->repository->find($id);
    }

    #[\Override]
    public function findByEmail(string $email): ?User
    {
        return $this->repository->findOneBy(['email' => $email]);
    }

    /** @return User[] */
    #[\Override]
    public function findAll(): array
    {
        return $this->repository->findBy([], ['createdAt' => 'DESC']);
    }
}
