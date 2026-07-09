<?php

declare(strict_types=1);

namespace App\Tests\Presentation\Api\Controller\User;

use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class ThrowingUserRepository implements UserRepositoryInterface
{
    public function save(User $user): void
    {
    }

    public function findById(Uuid $id): ?User
    {
        return null;
    }

    public function findByEmail(string $email): ?User
    {
        return null;
    }

    /** @return User[] */
    public function findAll(): array
    {
        throw new \RuntimeException('DB unavailable');
    }
}

final class UserListActionTest extends WebTestCase
{
    public function testReturnsEmptyListWhenNoUsers(): void
    {
        $client = static::createClient(['environment' => 'test']);
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $em->createQuery('DELETE FROM App\Domain\User\Entity\User')->execute();

        $client->request('GET', '/api/v1/users');

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
        $body = json_decode($client->getResponse()->getContent(), true);
        self::assertSame([], $body['data']);
    }

    public function testReturnsAllUsersWithCorrectStructure(): void
    {
        $client = static::createClient(['environment' => 'test']);
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $em->createQuery('DELETE FROM App\Domain\User\Entity\User')->execute();

        $em->persist($this->makeUser('Jan', 'Kowalski', 'jan@example.com'));
        $em->persist($this->makeUser('Anna', 'Nowak', 'anna@example.com'));
        $em->flush();

        $client->request('GET', '/api/v1/users');

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
        $body = json_decode($client->getResponse()->getContent(), true);

        self::assertArrayHasKey('data', $body);
        self::assertCount(2, $body['data']);

        $item = $body['data'][0];
        self::assertArrayHasKey('id', $item);
        self::assertArrayHasKey('firstName', $item);
        self::assertArrayHasKey('lastName', $item);
        self::assertArrayHasKey('email', $item);
        self::assertArrayHasKey('createdAt', $item);
        self::assertArrayHasKey('updatedAt', $item);
    }

    public function testUsersAreSortedByCreatedAtDesc(): void
    {
        $client = static::createClient(['environment' => 'test']);
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $em->createQuery('DELETE FROM App\Domain\User\Entity\User')->execute();

        $first = $this->makeUser('First', 'User', 'first@example.com');
        $em->persist($first);
        $em->flush();

        // One second apart ensures distinct createdAt values (MySQL DATETIME has 1s resolution).
        sleep(1);

        $second = $this->makeUser('Second', 'User', 'second@example.com');
        $em->persist($second);
        $em->flush();

        $client->request('GET', '/api/v1/users');

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
        $body = json_decode($client->getResponse()->getContent(), true);

        self::assertCount(2, $body['data']);
        self::assertSame($second->getId()->toRfc4122(), $body['data'][0]['id']);
        self::assertSame($first->getId()->toRfc4122(), $body['data'][1]['id']);
    }

    public function testReturns500WhenRepositoryThrows(): void
    {
        $client = static::createClient(['environment' => 'test']);
        static::getContainer()->set(UserRepositoryInterface::class, new ThrowingUserRepository());

        $client->request('GET', '/api/v1/users');

        self::assertResponseStatusCodeSame(Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    private function makeUser(string $firstName, string $lastName, string $email): User
    {
        return new User(
            id: Uuid::v7(),
            firstName: $firstName,
            lastName: $lastName,
            email: $email,
        );
    }
}
