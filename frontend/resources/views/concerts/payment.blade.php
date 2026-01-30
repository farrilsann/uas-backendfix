@extends('layouts.main')

@section('content')

<h1 class="text-2xl font-bold text-purple-700 mb-4">
    💳 Pembayaran
</h1>

<div class="border rounded-lg p-4 max-w-md">

    <p><strong>Konser:</strong> {{ $order['title'] }}</p>
    <p><strong>Jumlah:</strong> {{ $order['qty'] }} tiket</p>
    <p><strong>Total:</strong>
        <span class="text-purple-600 font-bold">
            Rp {{ number_format($order['total']) }}
        </span>
    </p>

    <button class="mt-4 w-full bg-green-600 text-white py-2 rounded">
        Bayar Sekarang
    </button>

</div>

@endsection
