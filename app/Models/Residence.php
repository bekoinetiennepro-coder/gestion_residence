<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Residence extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'owner_id',
        'name',
        'code',
        'type',
        'description',
        'email',
        'phone',
        'country',
        'city',
        'district',
        'address',
        'latitude',
        'longitude',
        'currency',
        'check_in_time',
        'check_out_time',
        'status',
        'validated_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'validated_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'residence_user')
            ->withPivot(['status', 'joined_at'])
            ->withTimestamps();
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function buildings(): HasMany
    {
        return $this->hasMany(Building::class);
    }

    public function roomTypes(): HasMany
    {
        return $this->hasMany(RoomType::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function amenities(): HasMany
    {
        return $this->hasMany(Amenity::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ResidencePhoto::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ResidenceStatusHistory::class)
            ->orderByDesc('decided_at');
    }

    public function ratePlans(): HasMany
    {
        return $this->hasMany(RatePlan::class);
    }

    public function roomTypeRates(): HasMany
    {
        return $this->hasMany(RoomTypeRate::class);
    }
}
