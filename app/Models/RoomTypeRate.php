<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomTypeRate extends Model
{
    protected $fillable = [
        'residence_id',
        'room_type_id',
        'rate_plan_id',
        'price_per_night',
        'start_date',
        'end_date',
        'min_nights',
        'max_nights',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_per_night' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'min_nights' => 'integer',
            'max_nights' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function residence(): BelongsTo
    {
        return $this->belongsTo(Residence::class);
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function ratePlan(): BelongsTo
    {
        return $this->belongsTo(RatePlan::class);
    }
}
