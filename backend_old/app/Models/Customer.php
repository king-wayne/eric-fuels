<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'vehicle_number',
        'loyalty_points'
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
