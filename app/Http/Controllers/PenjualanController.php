<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    public function store(Request $request)
    {
        Penjualan::create([
            'user_id' => 1,
            'total_pembayaran' => $request->total_pembayaran,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status' => 'selesai'
        ]);

        return back();
    }
}