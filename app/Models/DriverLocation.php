<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverLocation extends Model
{
    use HasFactory;
    protected $fillable = [
        'driver_id',
        'bus_id',
        'latitude',
        'longitude',
    ];

    // Relation to driver
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    // Relation to bus
    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }
}
