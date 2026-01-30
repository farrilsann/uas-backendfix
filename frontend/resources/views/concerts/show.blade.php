@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold">{{ $concert->title }}</h1>

<p>Artis: {{ $concert->artist }}</p>
<p>Lokasi: {{ $concert->location }}</p>
<p>Sisa tiket: {{ $concert->quota }}</p>

<form method="POST" action="/cart/add/{{ $concert->id }}">
@csrf
<input type="number" name="quantity" min="1" max="{{ $concert->quota }}" class="border p-2">
<button class="bg-green-600 text-white px-4 py-2">Pesan</button>
</form>
@endsection
