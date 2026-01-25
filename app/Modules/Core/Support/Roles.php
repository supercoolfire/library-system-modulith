<?php

namespace App\Modules\Core\Support;

class Roles
{
    public static function isAdmin(?string $role): bool
    {
        return $role === 'admin';
    }

    public static function isEmployee(?string $role): bool
    {
        return $role === 'employee';
    }
}
