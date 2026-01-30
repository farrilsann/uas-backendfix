<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Auth</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-700 via-purple-600 to-indigo-700 flex items-center justify-center">

    <!-- Card -->
    <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl px-8 py-10">
        <h2 class="text-center text-2xl font-bold text-purple-700 mb-6">
            @yield('title')
        </h2>

        @yield('content')
    </div>

</body>
</html>
