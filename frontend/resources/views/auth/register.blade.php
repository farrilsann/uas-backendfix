@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf

    <div>
        <label class="text-sm text-gray-600">Nama</label>
        <input type="text" name="name" required
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:outline-none">
    </div>

    <div>
        <label class="text-sm text-gray-600">Email</label>
        <input type="email" name="email" required
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:outline-none">
    </div>

    <div>
        <label class="text-sm text-gray-600">Password</label>
        <input type="password" name="password" required
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:outline-none">
    </div>

    <div>
        <label class="text-sm text-gray-600">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:outline-none">
    </div>

    <button type="submit"
        class="w-full bg-purple-600 text-red py-2 rounded-lg hover:bg-purple-700 transition">
        Register
    </button>

    <p class="text-center text-sm text-gray-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:underline">
            Login
        </a>
    </p>
</form>
@endsection
