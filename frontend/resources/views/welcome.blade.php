<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Amikom Concert</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gradient-to-b from-purple-900 via-purple-800 to-purple-700 flex items-center justify-center text-white">

    <main class="text-center max-w-xl px-6">
        <h1 class="text-5xl font-bold tracking-wide mb-4">
            AMIKOM CONCERT
        </h1>

        <p class="text-lg text-purple-200 mb-10 leading-relaxed">
            Sistem pemesanan tiket konser digital berbasis web
            untuk mendukung acara kampus Universitas Amikom.
        </p>

        <div class="flex justify-center gap-4">
            <a href="/login"
               class="px-8 py-3 rounded-full bg-white text-purple-800 font-semibold
                      hover:bg-purple-100 transition">
                Login
            </a>

            <a href="/register"
               class="px-8 py-3 rounded-full border border-white/60
                      hover:bg-white/10 transition">
                Daftar
            </a>
        </div>

        <p class="mt-12 text-sm text-purple-300">
            © {{ date('Y') }} Universitas Amikom Yogyakarta
        </p>
    </main>

</body>
</html>
