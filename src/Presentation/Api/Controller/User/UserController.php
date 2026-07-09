<?php

declare(strict_types=1);

namespace App\Presentation\Api\Controller\User;

use App\Application\User\Finder\UserFinder;
use App\Presentation\Api\Controller\Shared\Service\ApiResponseFactory;
use App\Presentation\Api\Dto\User\Input\CreateUserInput;
use App\Presentation\Api\Dto\User\Output\UserItemOutput;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\Uuid;

#[OA\Tag('User')]
#[Route('/api/v1/users')]
final class UserController extends AbstractController
{
    public function __construct(
        private readonly MessageBusInterface $commandBus,
        private readonly UserFinder $userFinder,
        private readonly ApiResponseFactory $apiResponseFactory,
        private readonly LoggerInterface $logger,
    ) {
    }

    #[OA\Get(
        path: '/api/v1/users',
        operationId: 'listUsers',
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of users.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: new Model(type: UserItemOutput::class))
                        ),
                    ]
                )
            ),
            new OA\Response(response: 500, description: 'Server error.'),
        ]
    )]
    #[Route('', name: 'app_api_v1_users_list', methods: ['GET'])]
    public function listAction(): JsonResponse
    {
        try {
            $users = $this->userFinder->getAll();
        } catch (\Throwable $exception) {
            $this->logger->error('Users list not fetched.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return $this->apiResponseFactory->fromException($exception);
        }

        return $this->apiResponseFactory->success(
            statusCode: Response::HTTP_OK,
            data: array_map(UserItemOutput::fromDto(...), $users),
        );
    }

    #[OA\Post(
        path: '/api/v1/users',
        operationId: 'createUser',
        requestBody: new OA\RequestBody(required: true, content: new Model(type: CreateUserInput::class)),
        responses: [
            new OA\Response(response: 201, description: 'User created.', content: new Model(type: UserItemOutput::class)),
            new OA\Response(response: 400, description: 'Validation error.'),
            new OA\Response(response: 409, description: 'Email already in use.'),
        ]
    )]
    #[Route('', name: 'app_api_v1_users_create', methods: ['POST'])]
    public function createAction(
        #[MapRequestPayload] CreateUserInput $input,
    ): JsonResponse {
        try {
            $command = $input->createCommand();
            $this->commandBus->dispatch($command);

            $user = $this->userFinder->getById($command->id);
        } catch (\Throwable $exception) {
            $this->logger->error('User has not been created.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return $this->apiResponseFactory->fromException($exception);
        }

        return $this->apiResponseFactory->success(
            statusCode: Response::HTTP_CREATED,
            data: UserItemOutput::fromDto($user),
        );
    }

    #[OA\Get(
        path: '/api/v1/users/{id}',
        operationId: 'getUserById',
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [
            new OA\Response(response: 200, description: 'User resource.', content: new Model(type: UserItemOutput::class)),
            new OA\Response(response: 404, description: 'User not found.'),
        ]
    )]
    #[Route('/{id}', name: 'app_api_v1_users_get', methods: ['GET'])]
    public function getAction(string $id): JsonResponse
    {
        try {
            if (!Uuid::isValid($id)) {
                return $this->apiResponseFactory->fromException(
                    new \InvalidArgumentException('Invalid UUID format.')
                );
            }

            $user = $this->userFinder->getById(Uuid::fromString($id));
        } catch (\Throwable $exception) {
            $this->logger->error('User not fetched.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return $this->apiResponseFactory->fromException($exception);
        }

        return $this->apiResponseFactory->success(
            statusCode: Response::HTTP_OK,
            data: UserItemOutput::fromDto($user),
        );
    }
}
