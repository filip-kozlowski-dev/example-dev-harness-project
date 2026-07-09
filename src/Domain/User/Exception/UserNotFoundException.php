<?php

declare(strict_types=1);

namespace App\Domain\User\Exception;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

final class UserNotFoundException extends HttpException
{
    public function __construct(?\Throwable $previous = null)
    {
        parent::__construct(Response::HTTP_NOT_FOUND, 'User not found.', $previous);
    }
}
