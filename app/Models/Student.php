<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    use HasFactory;
    use HasApiTokens, HasFactory, Notifiable;
    public $guard='student';

    protected $fillable = [
       'name',
        'wnumber',
        'department_id',
        'batch_id',
        'password',
        'studentid',
        'route_id',
        'status'
    ];
    public function route()
    {
        return $this->belongsTo(Route::class);
    }
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
