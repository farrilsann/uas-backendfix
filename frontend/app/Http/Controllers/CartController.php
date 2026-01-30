<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function add(Request $request, $id)
    {
        $concert = Concert::findOrFail($id);
        $qty = $request->qty;

        if ($qty > $concert->quota) {
            return back()->with('error', 'Tiket tidak cukup');
        }

        $cart = Session::get('cart', []);
        $cart[$id] = [
            'title' => $concert->title,
            'price' => $concert->price,
            'qty' => $qty
        ];

        Session::put('cart', $cart);

        return redirect()->route('cart.index');
    }

    public function index()
    {
        $cart = Session::get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function checkout()
    {
        $cart = Session::get('cart', []);

        foreach ($cart as $id => $item) {
            $concert = Concert::find($id);
            $concert->quota -= $item['qty'];
            $concert->save();
        }

        Session::forget('cart');
        return redirect('/')->with('success', 'Pembelian berhasil!');
    }
}
