<?php

namespace App\Exceptions;

use RuntimeException;

class CoreApiException extends RuntimeException
{
    /**
     * @param  array<string, mixed>  $errors
     */
    public function __construct(
        string $message,
        protected int $statusCode = 502,
        protected array $errors = [],
    ) {
        parent::__construct($message, $statusCode);
    }

    public function statusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * @return array<string, mixed>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    public function isUnauthorized(): bool
    {
        return $this->statusCode === 401;
    }
}
