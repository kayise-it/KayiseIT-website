<?php

namespace App\Bootstrap;

/**
 * Laravel's HandleExceptions bootstrapper sets error_reporting(-1), which
 * re-enables E_DEPRECATED. On PHP 8.4+ that floods CLI/web with vendor noise
 * from Laravel 9. Re-apply the same mask as public/.user.ini after that runs.
 */
class SuppressPhpDeprecations
{
    public function bootstrap($app): void
    {
        if (PHP_VERSION_ID < 80400) {
            return;
        }

        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
    }
}
