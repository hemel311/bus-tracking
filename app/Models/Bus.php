<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;

    protected $fillable = [
        'bus_no',
        'bus_name',
        'route_id',
        'trip_status', // add this
    ];

    // Relationship with Route
    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    // Relationship with Schedules
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // Relationship with Driver
    public function driver()
    {
        return $this->hasOne(Driver::class, 'bus_id', 'id');
    }

    // Auto-create a schedule after bus is created
    protected static function booted()
    {
        static::created(function ($bus) {
            if ($bus->schedules()->count() === 0) {
                $bus->schedules()->create([
                    'departure_time' => null,
                    'is_active' => 0,
                ]);
            }
        });
    }
}
