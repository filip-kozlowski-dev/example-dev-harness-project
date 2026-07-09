<?php

declare(strict_types=1);

namespace App\Presentation\Api\Dto\User\Output;

use App\Application\User\Dto\UserDto;
use OpenApi\Attributes as OA;

final class UserItemOutput
{
    #[OA\Property(example: '0197f1c2-1234-7abc-9def-000000000001')]
    public string $id = '';

    #[OA\Property(example: 'Jan')]
    public string $firstName = '';

    #[OA\Property(example: 'Kowalski')]
    public string $lastName = '';

    #[OA\Property(example: 'jan.kowalski@example.com')]
    public string $email = '';

    #[OA\Property(example: '2026-07-09T00:00:00+00:00')]
    public string $createdAt = '';

    #[OA\Property(example: null, nullable: true)]
    public ?string $updatedAt = null;

    public static function fromDto(UserDto $dto): self
    {
        $output = new self();
        $output->id = $dto->id->toRfc4122();
        $output->firstName = $dto->firstName;
        $output->lastName = $dto->lastName;
        $output->email = $dto->email;
        $output->createdAt = $dto->createdAt->format(\DateTimeInterface::ATOM);
        $output->updatedAt = $dto->updatedAt?->format(\DateTimeInterface::ATOM);

        return $output;
    }
}