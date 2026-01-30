@extends('layouts.main')

@section('content')
<div class="max-w-md mx-auto px-6">

    <div class="bg-white rounded-2xl shadow p-12 text-center">

        <h1 class="text-2xl font-semibold text-purple-800 mb-2">
            Pembayaran Berhasil
        </h1>

        <p class="text-gray-500 mb-8">
            Tiket kamu berhasil dibeli
        </p>

        <a href="{{ route('dashboard') }}"
           class="bg-purple-600 text-red px-8 py-3 rounded-lg hover:bg-purple-700">
            Kembali ke Dashboard
        </a>

    </div>
</div>
@endsection
