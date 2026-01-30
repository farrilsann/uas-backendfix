@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center">
    <div class="bg-white p-10 rounded-xl shadow text-center max-w-md">
        <h1 class="text-3xl font-bold text-purple-700 mb-4">
            Pembayaran Berhasil 🎉
        </h1>

        <p class="text-gray-600 mb-6">
            Tiket berhasil dibeli
        </p>

        <a href="{{ route('dashboard') }}"
           class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
