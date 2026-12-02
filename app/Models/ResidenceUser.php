<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ResidenceUser extends Pivot
{
    protected $table = 'residence_user';

    protected $fillable = [
        'residence_id',
        'user_id',
        'status',
        'joined_at',
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
        ];
    }
}
