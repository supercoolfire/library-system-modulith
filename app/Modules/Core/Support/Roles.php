<?php

namespace App\Modules\Core\Support;

class Roles
{
    public const ADMIN = 'admin';
    public const EMPLOYEE = 'employee';

    public static function all(): array
    {
        return [
            self::ADMIN,
            self::EMPLOYEE,
        ];
    }
}
