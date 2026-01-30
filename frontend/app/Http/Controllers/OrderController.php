<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Concert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        return view('orders.index', [
            'orders' => Order::with('concert')->where('user_id', Auth::id())->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'concert_id' => 'required|exists:concerts,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $concert = Concert::findOrFail($request->concert_id);

        if ($concert->quota < $request->quantity) {
            return back()->with('error', 'Kuota tiket tidak mencukupi');
        }

        $total = $concert->price * $request->quantity;

        Order::create([
            'user_id' => Auth::id(),
            'concert_id' => $concert->id,
            'quantity' => $request->quantity,
            'total_price' => $total,
            'status' => 'pending',
        ]);

        $concert->decrement('quota', $request->quantity);

        return redirect('/orders')->with('success', 'Tiket berhasil dipesan!');
    }
}
