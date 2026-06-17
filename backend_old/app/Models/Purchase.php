<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id',
        'supplier_id',
        'fuel_product_id',
        'quantity_liters',
        'unit_cost',
        'total_cost',
        'received_at',
        'invoice_number'
    ];

    protected $dates = ['received_at'];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function fuelProduct()
    {
        return $this->belongsTo(FuelProduct::class);
    }
}
