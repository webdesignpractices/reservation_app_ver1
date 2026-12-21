<?php

namespace App\Services;

use App\Enums\StaffStatus;
use App\Models\Admin;
use App\Models\Staff;


class BookingAuth
{

    public static function isStaffOrAdmin(){

        $admin = auth('admin')->user();
        if($admin !== null){
            return (bool) ($admin->is_admin ?? true);
        }

        $staff = auth('staff')->user();
        return $staff !== null && $staff->status === StaffStatus::Active;
    }
    public static function isAdmin(): bool
    {
        return (bool)(auth('admin')->user()?->is_admin ?? false);
    }

    public static function currentActor(): mixed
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