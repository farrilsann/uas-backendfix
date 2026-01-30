@extends('layouts.app')

@section('content')
<div class="grid lg:grid-cols-2 gap-16 items-center">

    <!-- LEFT -->
    <div>
        <h2 class="text-5xl font-extrabold leading-tight mb-6">
            Sistem Pemesanan<br>
            Tiket Konser Kampus
        </h2>

        <p class="text-purple-200 text-lg mb-10 max-w-xl">
            Amikom Concert merupakan platform resmi pemesanan tiket konser
            kampus dengan sistem modern, cepat, dan terintegrasi.
        </p>

        <div class="flex gap-6">
            <button class="bg-pink-500 hover:bg-pink-600 px-8 py-4 rounded-xl font-semibold transition">
                Lihat Konser
            </button>

            <button class="border border-pink-400 hover:bg-pink-400/10 px-8 py-4 rounded-xl transition">
                Pesanan Saya
            </button>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="space-y-6">

        <div class="bg-white/10 backdrop-blur border border-white/10 rounded-2xl p-8">
            <h3 class="text-xl font-semibold mb-2">Konser Terdekat</h3>
            <p class="text-purple-200">
                Amikom Fest 2026<br>
                Jazz Night Amikom<br>
                EDM Campus Party
            </p>
        </div>

        <div class="bg-white/10 backdrop-blur border border-white/10 rounded-2xl p-8">
            <h3 class="text-xl font-semibold mb-2">Keunggulan Sistem</h3>
            <ul class="text-purple-200 space-y-1">
                <li>• Pemesanan cepat</li>
                <li>• Data aman</li>
                <li>• Integrasi microservice</li>
            </ul>
        </div>

    </div>

</div>
@endsection
