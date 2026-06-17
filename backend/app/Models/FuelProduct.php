<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id',
        'name',
        'code',
        'price_per_liter',
        'stock_liters',
        'reorder_level',
        'status'
    ];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function inventoryTransactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }
}
