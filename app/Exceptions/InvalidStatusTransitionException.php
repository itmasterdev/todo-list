<?php

declare(strict_types=1);

namespace App\Exceptions;

final class InvalidStatusTransitionException extends \RuntimeException
{
    public function __construct(string $message = 'Недопустимая смена статуса')
    {
        parent::__construct($message, 422);
    }
}
