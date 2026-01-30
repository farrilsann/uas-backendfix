<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Concert App</title>
    @vite('resources/css/app.css')
</head>

<nav class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- Kiri: Judul + Sapaan -->
        <div class="flex flex-col">
            <a href="{{ route('dashboard') }}"
               class="text-xl font-bold text-purple-800 leading-tight">
                Concert Ticket Website
            </a>

            <span class="text-sm text-purple-500">
                Hai, {{ Auth::user()->name }} 👋
            </span>
        </div>

        <!-- Kanan: Menu -->
        <div class="flex items-center gap-6">
            <a href="{{ route('concerts.index') }}"
               class="text-gray-600 hover:text-purple-600 transition">
                Konser
            </a>

            <a href="{{ route('cart.index') }}"
               class="text-gray-600 hover:text-purple-600 transition">
                Keranjang
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-500 hover:text-red-600 transition">
                    Logout
                </button>
            </form>
        </div>

    </div>
</nav>

@if(auth()->user()->email === 'admin@gmail.com')
    <a href="{{ route('admin.concerts.create') }}"
       class="text-purple-600 font-semibold">
        + Tambah Konser
    </a>
@endif



<body class="min-h-screen bg-gradient-to-br from-purple-600 to-purple-800 font-sans">

    <!-- CONTENT -->
    <main class="py-14">
        @yield('content')
    </main>

</body>
</html>
