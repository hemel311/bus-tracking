<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
class Driver extends Authenticatable
{
    
    use HasApiTokens, HasFactory, Notifiable;
    public $guard='Driver';

    protected $fillable = [
        'name',
        'mobile',
        'password',
        'bus_id',
        'status'
    ];
    public function bus()
    {
       return $this->belongsTo(Bus::class, 'bus_id');
    }
}
