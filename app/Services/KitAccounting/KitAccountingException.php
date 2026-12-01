<?php

namespace App\Services\KitAccounting;

use RuntimeException;

class KitAccountingException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly ?string $codeKey = null,
        public readonly int $httpStatus = 0,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
    }
}
