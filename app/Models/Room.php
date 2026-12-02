<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'residence_id',
        'building_id',
        'floor_id',
        'room_type_id',
        'name',
        'code',
        'description',
        'capacity',
        'max_adults',
        'max_children',
        'area',
        'status',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'max_adults' => 'integer',
            'max_children' => 'integer',
            'area' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function residence(): BelongsTo
    {
        return $this->belongsTo(Residence::class);
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(
            Amenity::class,
            'room_amenities',
            'room_id',
            'amenity_id'
        )->withPivot('residence_id')->withTimestamps();
    }

    public function photos(): HasMany
    {
        return $this->hasMany(RoomPhoto::class);
    }
}
