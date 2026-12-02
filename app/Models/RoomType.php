<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    protected $fillable = [
        'residence_id',
        'name',
        'code',
        'description',
        'default_capacity',
        'default_adults',
        'default_children',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'default_capacity' => 'integer',
            'default_adults' => 'integer',
            'default_children' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function residence(): BelongsTo
    {
        return $this->belongsTo(Residence::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function rates(): HasMany
    {
        return $this->hasMany(RoomTypeRate::class);
    }
}
