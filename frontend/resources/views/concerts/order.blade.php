@extends('layouts.main')

@section('content')

<nav class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- Kiri: Judul + Sapaan -->
        <div class="flex flex-col">
            <a href="{{ route('dashboard') }}"
               class="text-xl font-bold text-purple-800 leading-tight">
                Concert Ticket Website
            </a>

            <span class="text-sm text-purple-500">
                Hai, {{ Auth::user()->name }} 👋
            </span>
        </div>

        <!-- Kanan: Menu -->
        <div class="flex items-center gap-6">
            <a href="{{ route('concerts.index') }}"
               class="text-gray-600 hover:text-purple-600 transition">
                Konser
            </a>

            <a href="{{ route('cart.index') }}"
               class="text-gray-600 hover:text-purple-600 transition">
                Keranjang
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-500 hover:text-red-600 transition">
                    Logout
                </button>
            </form>
        </div>

    </div>
</nav>

<div class="max-w-md mx-auto px-6">

    <div class="bg-white rounded-2xl shadow p-10">

        <h1 class="text-2xl font-semibold text-purple-800 text-center mb-2">
            {{ $concert->title }}
        </h1>
        <p class="text-gray-500 text-center mb-8">
            Harga: Rp {{ number_format($concert->price) }}
        </p>

        <form method="POST" action="{{ route('concerts.addToCart', $concert->id) }}" class="space-y-4">
            @csrf

            <div>
                <label class="text-sm text-gray-600">
                    Jumlah Tiket
                </label>
                <input type="number" name="qty" min="1" required
                       class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>

            <button
                class="w-full bg-purple-600 text-red py-3 rounded-lg hover:bg-purple-700">
                Masukkan Keranjang
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('concerts.index') }}"
               class="text-purple-600 hover:underline">
                ← Kembali
            </a>
        </div>

    </div>
</div>
@endsection
