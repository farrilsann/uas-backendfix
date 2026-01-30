<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Concert;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'concert_id' => 'required|exists:concerts,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $concert = Concert::findOrFail($request->concert_id);
        $total = $concert->price * $request->quantity;

        $order = Order::create([
            'user_id' => $request->user_id,
            'concert_id' => $concert->id,
            'quantity' => $request->quantity,
            'total_price' => $total
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Order berhasil dibuat',
            'data' => $order
        ]);
    }
}
