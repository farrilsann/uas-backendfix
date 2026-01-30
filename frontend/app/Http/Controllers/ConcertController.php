<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use Illuminate\Http\Request;

class ConcertController extends Controller
{
    public function index()
    {
        $concerts = Concert::all();
        return view('concerts.index', compact('concerts'));
    }

    public function order($id)
    {
        $concert = Concert::findOrFail($id);
        return view('concerts.order', compact('concert'));
    }

    public function addToCart(Request $request, $id)
    {
        $concert = Concert::findOrFail($id);

        $request->validate([
            'qty' => 'required|integer|min:1|max:' . $concert->quota
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $request->qty;
            $cart[$id]['subtotal'] = $cart[$id]['qty'] * $concert->price;
        } else {
            $cart[$id] = [
                'id' => $concert->id,
                'title' => $concert->title,
                'price' => $concert->price,
                'qty' => $request->qty,
                'subtotal' => $concert->price * $request->qty,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Tiket masuk ke keranjang 🛒');
    }

    public function cart()
    {
        $cart = session('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        // Kurangi quota setelah pembayaran
        foreach ($cart as $item) {
            $concert = Concert::find($item['id']);

            if ($concert) {
                $concert->quota -= $item['qty'];
                $concert->save();
            }
        }

        // Kosongkan keranjang
        session()->forget('cart');

        // 🔥 KE HALAMAN BERHASIL
        return view('payment.success');
    }
}
