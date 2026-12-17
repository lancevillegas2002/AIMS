<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when an account change would leave the system without a Super Admin.
 */
class LastSuperAdminException extends RuntimeException
{
    public function __construct(string $action)
    {
        parent::__construct("The last Super Admin cannot be {$action}.");
    }
}
