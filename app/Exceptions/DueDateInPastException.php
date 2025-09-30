<?php

declare(strict_types=1);

namespace App\Exceptions;

final class DueDateInPastException extends \RuntimeException
{
    public function __construct(string $message = 'Дата дедлайну не може бути в минулому.')
    {
        parent::__construct($message, 422);
    }
}
