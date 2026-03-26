<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;
    protected $fillable = [
        'bus_id',
        'departure_time',
        'is_active',
    ];

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }
}
