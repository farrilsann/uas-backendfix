@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow text-center">
    <h1 class="text-3xl font-bold text-green-600">🎉 Pembayaran Berhasil</h1>
    <p class="mt-4">Tiket kamu sudah dikonfirmasi.</p>

    <a href="{{ route('concerts.index') }}"
       class="mt-6 inline-block bg-black text-white px-6 py-2 rounded">
       Kembali ke Konser
    </a>
</div>
@endsection
