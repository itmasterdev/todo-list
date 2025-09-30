<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

abstract class DomainException extends RuntimeException
{
    /** @var array<string,mixed> */
    protected array $context = [];

    public function context(): array
    {
        return $this->context;
    }
}
