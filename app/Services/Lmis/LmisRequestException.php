<?php

namespace App\Services\Lmis;

use RuntimeException;
use Throwable;

class LmisRequestException extends RuntimeException
{
    public function __construct(
        string $message,
        int $status = 0,
        public readonly ?string $errorCode = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $status, $previous);
    }
}
