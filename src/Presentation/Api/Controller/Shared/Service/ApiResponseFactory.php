<?php

declare(strict_types=1);

namespace App\Presentation\Api\Controller\Shared\Service;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Messenger\Exception\HandlerFailedException;

final readonly class ApiResponseFactory
{
    public function success(int $statusCode, object|array $data = []): JsonResponse
    {
        return new JsonResponse(
            data: ['data' => $data],
            status: $statusCode,
        );
    }

    public function fromException(\Throwable $exception): JsonResponse
    {
        $unwrapped = $this->unwrap($exception);

        $status = $unwrapped instanceof HttpExceptionInterface
            ? $unwrapped->getStatusCode()
            : Response::HTTP_INTERNAL_SERVER_ERROR;

        $message = Response::HTTP_INTERNAL_SERVER_ERROR === $status
            ? 'Something went wrong.'
            : $unwrapped->getMessage();

        return new JsonResponse(
            data: [
                'title' => Response::$statusTexts[$status] ?? 'Error',
                'status' => $status,
                'detail' => $message,
            ],
            status: $status,
            headers: ['Content-Type' => 'application/problem+json'],
        );
    }

    private function unwrap(\Throwable $exception): \Throwable
    {
        if ($exception instanceof HandlerFailedException && null !== $exception->getPrevious()) {
            return $this->unwrap($exception->getPrevious());
        }

        return $exception;
    }
}
