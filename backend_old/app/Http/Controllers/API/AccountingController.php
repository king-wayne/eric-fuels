<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AccountingEntry;
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    public function balance(Request $request)
    {
        $stationId = $request->query('station_id');

        $query = AccountingEntry::query();
        if ($stationId) {
            $query->where('station_id', $stationId);
        }

        $balance = $query->sum('credit') - $query->sum('debit');

        return response()->json(['balance' => $balance]);
    }
}
