@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-10 py-12">

    <!-- TITLE -->
    <div class="mb-10">
        <h1 class="text-3xl font-semibold text-purple-700">
            Dashboard
        </h1>
        <p class="text-gray-500 mt-1">
            Kelola tiket konser kamu
        </p>
    </div>

    <!-- MENU -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <a href="{{ route('concerts.index') }}"
           class="bg-white rounded-xl p-8 shadow hover:shadow-lg transition border">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">
                🎟 Tiket Konser
            </h2>
            <p class="text-gray-500">
                Lihat daftar konser dan pesan tiket
            </p>
        </a>

        <a href="{{ route('cart.index') }}"
           class="bg-white rounded-xl p-8 shadow hover:shadow-lg transition border">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">
                🛒 Keranjang
            </h2>
            <p class="text-gray-500">
                Tiket yang siap dibayar
            </p>
        </a>

    </div>

    <!-- LOGOUT -->
    <form method="POST" action="{{ route('logout') }}" class="mt-14">
        @csrf
        <button class="text-red-500 font-semibold hover:underline">
            Logout
        </button>
    </form>

</div>
@endsection
