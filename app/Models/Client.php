<?php

namespace App\Models;

use Kayise\CustomerCrm\Models\Customer;

/**
 * @deprecated Prefer Kayise\CustomerCrm\Models\Customer — kept as BC alias for views/controllers.
 */
class Client extends Customer
{
    // Legacy constants (same values as Customer::KIND_*)
    public const STATUS_LEAD = self::KIND_LEAD;
    public const STATUS_CLIENT = self::KIND_CLIENT;
}
