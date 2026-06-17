<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'fuel_product_id',
        'station_id',
        'transaction_type',
        'quantity_liters',
        'reference',
        'performed_by',
        'notes'
    ];

    public function fuelProduct()
    {
        return $this->belongsTo(FuelProduct::class);
    }

    public function station()
    {
        return $this->belongsTo(Station::class);
    }
}
