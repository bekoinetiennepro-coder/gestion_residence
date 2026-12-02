<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RatePlan extends Model
{
    protected $fillable = [
        'residence_id',
        'name',
        'code',
        'description',
        'is_refundable',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_refundable' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function residence(): BelongsTo
    {
        return $this->belongsTo(Residence::class);
    }

    public function rates(): HasMany
    {
        return $this->hasMany(RoomTypeRate::class);
    }
}
