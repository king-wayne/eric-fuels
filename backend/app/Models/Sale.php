<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id',
        'fuel_product_id',
        'employee_id',
        'customer_id',
        'liters',
        'unit_price',
        'total_amount',
        'payment_method',
        'sale_time',
        'shift'
    ];

    protected $dates = ['sale_time'];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function fuelProduct()
    {
        return $this->belongsTo(FuelProduct::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
