<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;
    protected $fillable=['name','start_point','stop_point'];

    public function busses()
    {
        return $this->hasMany(Bus::class);
    }
}
