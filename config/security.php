<?php

$flag = static function (string $key, bool $default): bool {
    $value = env($key);

    if ($value === null || $value === '') {
        return $default;
    }

    return filter_var($value, FILTER_VALIDATE_BOOLEAN);
};

return [

    /*
    | Email code asked after a staff member has a password.
    | Off while claim-by-work-email is being tested.
    */
    'two_factor_enabled' => $flag('SECURITY_TWO_FACTOR', false),

    /*
    | When off, any non-empty password is accepted.
    | When on, passwords need 8 characters with upper, lower, a number, and a symbol.
    */
    'strict_passwords' => $flag('SECURITY_STRICT_PASSWORDS', false),

    'two_factor_expires_minutes' => (int) env('SECURITY_TWO_FACTOR_EXPIRES', 10),

];
