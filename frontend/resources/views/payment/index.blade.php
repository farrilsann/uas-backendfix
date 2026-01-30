@extends('layouts.main')

@section('content')
<div class="max-w-md mx-auto px-6">

    <div class="bg-white rounded-2xl shadow p-10">

        <h1 class="text-3xl font-semibold text-purple-800 text-center mb-2">
            Pembayaran
        </h1>
        <p class="text-gray-500 text-center mb-8">
            Pilih metode pembayaran
        </p>

        <form method="POST" action="{{ route('payment.process') }}" class="space-y-4">
            @csrf

            <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer">
                <input type="radio" name="method" required>
                <span class="text-gray-700">Transfer Bank</span>
            </label>

            <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer">
                <input type="radio" name="method" required>
                <span class="text-gray-700">E-Wallet</span>
            </label>

            <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer">
                <input type="radio" name="method" required>
                <span class="text-gray-700">QRIS</span>
            </label>

            <button
                class="w-full mt-6 bg-purple-600 text-red py-3 rounded-lg hover:bg-purple-700">
                Bayar
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('cart.index') }}"
               class="text-purple-600 text-sm hover:underline">
                ← Kembali ke Keranjang
            </a>
        </div>

    </div>
</div>
@endsection
