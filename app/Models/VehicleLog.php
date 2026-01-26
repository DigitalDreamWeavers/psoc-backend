<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleLog extends Model
{
    use HasFactory;

    // Allow mass assignment for these columns
    protected $fillable = [
        'vehicle_type',
        'vehicle_color',
        'confidence',
        'image_path',
        'detected_at',
    ];
}
