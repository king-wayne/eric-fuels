<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'manager_name',
        'phone',
        'email',
        'address',
        'status'
    ];

    public function fuels()
    {
        return $this->hasMany(FuelProduct::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
