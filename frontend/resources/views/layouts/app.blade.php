<body class="bg-gray-100 font-sans">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-10 py-4 flex justify-between items-center">

            <a href="{{ route('dashboard') }}"
               class="text-xl font-bold text-purple-700">
                Dashboard
            </a>

            <div class="flex items-center gap-6">
                <a href="{{ route('concerts.index') }}"
                   class="text-gray-600 hover:text-purple-600 font-medium">
                    Konser
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-500 hover:text-red-600 font-medium">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </nav>
    <nav class="bg-purple-700 text-white px-8 py-4 flex justify-between items-center">
    <div class="font-bold text-lg">
        Concert Ticket
    </div>

    <div class="flex items-center gap-6">
        <a href="{{ route('concerts.index') }}" class="hover:underline">
            Konser
        </a>

        <a href="{{ route('cart.index') }}" class="relative hover:underline">
            Keranjang
            @if(session('cart'))
                <span class="ml-1 bg-red-500 text-xs px-2 py-0.5 rounded-full">
                    {{ count(session('cart')) }}
                </span>
            @endif
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="bg-red-500 px-3 py-1 rounded hover:bg-red-600">
                Logout
            </button>
        </form>
    </div>
</nav>


    <!-- Page Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

</body>
