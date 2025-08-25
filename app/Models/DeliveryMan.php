<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryMan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'status',
        'latitude',
        'longitude',
        'last_seen_at',
    ];
}
