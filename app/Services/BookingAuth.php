<?php

namespace App\Services;

//use App\Enums\StaffStatus;

class BookingAuth
{
    public static function isStaffOrAdmin(): bool
    {
        return (bool)(auth('admin')->user()?->is_admin ?? false);

    }
}