<?php

namespace App\Services;

use App\Enums\StaffStatus;

class BookingAuth
{
    public static function isStaffSide(): bool
    {
        $isAdmin = (bool)(auth('admin')->user()?->is_admin ?? false);

        return $isAdmin;
    }
}