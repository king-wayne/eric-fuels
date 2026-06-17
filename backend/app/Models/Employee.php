<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id',
        'name',
        'email',
        'phone',
        'role',
        'hired_at',
        'status'
    ];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
