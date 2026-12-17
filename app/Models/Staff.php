<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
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
        ];
    }
}
