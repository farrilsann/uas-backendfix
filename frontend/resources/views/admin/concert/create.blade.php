@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-purple-50 flex items-center justify-center">

    <div class="bg-white w-full max-w-xl rounded-xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-purple-700 text-center mb-6">
            Tambah Konser Baru
        </h2>

        <form method="POST" action="{{ route('admin.concerts.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="text-sm text-gray-600">Judul Konser</label>
                <input type="text" name="title" required
                    class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>

            <div>
                <label class="text-sm text-gray-600">Artis</label>
                <input type="text" name="artist" required
                    class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>

            <div>
                <label class="text-sm text-gray-600">Tanggal</label>
                <input type="date" name="date" required
                    class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>

            <div>
                <label class="text-sm text-gray-600">Lokasi</label>
                <input type="text" name="location" required
                    class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-gray-600">Harga</label>
                    <input type="number" name="price" required
                        class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Quota</label>
                    <input type="number" name="quota" required
                        class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>
            </div>

            <button
                class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition">
                Simpan Konser
            </button>

            <a href="{{ route('concerts.index') }}"
               class="block text-center text-sm text-gray-500 hover:underline">
                ← Kembali
            </a>
        </form>
    </div>

</div>
@endsection
