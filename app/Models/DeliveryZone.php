<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'restaurant_id',
        'type',
        'polygon',
        'center_lat',
        'center_lng',
        'radius_m',
        'active'
    ];

    protected $casts = [
        'polygon' => 'array',
        'active'  => 'boolean',
    ];

    public function restaurant() {
        return $this->belongsTo(Restaurant::class);
    }
}
