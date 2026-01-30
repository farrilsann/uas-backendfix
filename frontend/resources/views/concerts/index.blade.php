@extends('layouts.main')

@section('content')

<div class="max-w-6xl mx-auto px-6">

    <div class="bg-white rounded-2xl shadow p-10">

        <h1 class="text-3xl font-semibold text-purple-800 text-center mb-2">
            Daftar Konser
        </h1>
        <p class="text-gray-500 text-center mb-10">
            Pilih konser favoritmu
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($concerts as $concert)
                <div class="border rounded-xl p-6 flex flex-col justify-between">

                    <div>
                        <h2 class="text-lg font-semibold text-purple-800 mb-1">
                            {{ $concert->title }}
                        </h2>
                        <p class="text-sm text-gray-500 mb-3">
                            Kuota: {{ $concert->quota }} tiket
                        </p>
                        <p class="font-semibold text-purple-600">
                            Rp {{ number_format($concert->price) }}
                        </p>
                    </div>

                    <a href="{{ route('concerts.order', $concert->id) }}"
                       class="mt-6 text-center bg-purple-600 text-red py-2 rounded-lg hover:bg-purple-700">
                        Pesan Tiket
                    </a>

                </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('dashboard') }}"
               class="text-purple-600 hover:underline">
                ← Kembali ke Dashboard
            </a>
        </div>

    </div>
</div>
@endsection
