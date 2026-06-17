<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountingEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id',
        'entry_date',
        'description',
        'debit',
        'credit',
        'balance',
        'category'
    ];

    protected $dates = ['entry_date'];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }
}
