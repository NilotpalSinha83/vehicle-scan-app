<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleScan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'image_path',
        'image_hash',
        'plate_number',
        'vehicle_type',
        'confidence',
        'address',
        'speed',
        'captured_at',
        'raw_response',
        'status',
    ];

    protected $casts = [
        'raw_response' => 'array',
        'captured_at' => 'datetime',
    ];
}
