@extends('layouts.main')

@section('content')


<div class="max-w-4xl mx-auto px-6">

    <div class="bg-white rounded-2xl shadow p-10">

        <h1 class="text-3xl font-semibold text-purple-800 text-center mb-2">
            Dashboard
        </h1>
        <p class="text-gray-500 text-center mb-10">
            Pilih menu untuk melanjutkan
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <a href="{{ route('concerts.index') }}"
               class="border rounded-xl p-6 hover:bg-gray-50 transition">
                <h2 class="text-lg font-semibold text-purple-800 mb-1">
                    Tiket Konser
                </h2>
                <p class="text-gray-500 text-sm">
                    Lihat dan pesan tiket konser
                </p>
            </a>

            <a href="{{ route('cart.index') }}"
               class="border rounded-xl p-6 hover:bg-gray-50 transition">
                <h2 class="text-lg font-semibold text-purple-800 mb-1">
                    Keranjang
                </h2>
                <p class="text-gray-500 text-sm">
                    Tiket yang siap dibayar
                </p>
            </a>

        </div>

        <div class="text-center mt-10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
            </form>
        </div>

    </div>
</div>
@endsection
