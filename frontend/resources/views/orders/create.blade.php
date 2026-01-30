@extends('layout')

@section('content')
<h2>Order Tiket</h2>

<form method="POST" action="/orders">
    @csrf
    <input type="number" name="userId" placeholder="User ID">
    <br><br>

    <select name="concertId">
        <option value="1">Jazz AMIKOM</option>
        <option value="2">Rock AMIKOM</option>
    </select>
    <br><br>

    <input type="number" name="quantity" placeholder="Jumlah Tiket">
    <br><br>

    <button type="submit">Buat Order</button>
</form>
@endsection
