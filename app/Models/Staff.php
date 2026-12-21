<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Staff extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'status',
        'staff_code',
        'password',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status' => \App\Enums\StaffStatus::class,
        ];
    }
}
