<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Boat extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'boat_type_id',
        'trips_per_day',
        'location_notes',
        'photo',
    ];

    protected $casts = [
        'trips_per_day' => 'integer',
    ];

    public function boatType(): BelongsTo
    {
        return $this->belongsTo(BoatType::class);
    }
}
