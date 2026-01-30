<?php

namespace App\Http\Controllers;

use App\Models\Concert;

class CheckoutController extends Controller
{
    public function process()
    {
        $cart = session('cart', []);

        foreach ($cart as $id => $item) {
            $concert = Concert::find($id);
            $concert->quota -= $item['quantity'];
            $concert->save();
        }

        session()->forget('cart');

        return redirect()->route('checkout.success');
    }

    public function success()
    {
        return view('checkout.success');
    }
}
