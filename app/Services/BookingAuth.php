<?php

namespace App\Services;

use App\Enums\StaffStatus;
use App\Models\Admin;
use App\Models\Staff;


class BookingAuth
{

    public static function isStaffOrAdmin(){

        $staff = auth('staff')->check();
        return auth('admin')->check() || $staff !== null && $staff->status === StaffStatus::Active;
    }
    public static function isAdmin(): bool
    {
        return (bool)(auth('admin')->user()?->is_admin ?? false);
    }

    public static function currrentActor(): mixed
    {
        return auth('admin')->user() ?? auth('staff')->user();
    }

    public static function actorName(): string
    {
        $actor = self::currentActor();

        if($actor === null){
            return 'ゲスト';
        }

        return $actor->name
            ?? $actor->staff_code
            ?? '名称未設定';
    }
}