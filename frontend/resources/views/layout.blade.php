<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Amikom Concert</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-br from-purple-900 via-purple-800 to-indigo-900 min-h-screen text-white">

    <!-- NAVBAR -->
    <nav class="border-b border-white/10 backdrop-blur bg-purple-950/70">
        <div class="max-w-7xl mx-auto px-8 py-5 flex justify-between items-center">
            <h1 class="text-2xl font-bold tracking-wide">
                Amikom Concert
            </h1>

            <div class="flex gap-8 text-sm font-medium">
                <a href="#" class="hover:text-pink-400 transition">Home</a>
                <a href="#" class="hover:text-pink-400 transition">Concert</a>
                <a href="#" class="hover:text-pink-400 transition">Order</a>
                <a href="#" class="hover:text-pink-400 transition">Login</a>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto px-8 py-16">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="text-center text-sm text-purple-300 py-6">
        © {{ date('Y') }} Amikom Concert
    </footer>

</body>
</html>
