
@if(auth()->user()->email === 'admin@gmail.com')
    <a href="{{ route('admin.concerts.create') }}"
       class="text-purple-600 font-semibold">
        + Tambah Konser
    </a>
@endif

<div class="flex items-center gap-6">

    @if(auth()->user()->email !== 'admin@gmail.com')
        <a href="{{ route('concerts.index') }}"
           class="text-gray-600 hover:text-purple-600">
            Konser
        </a>

        <a href="{{ route('cart.index') }}"
           class="text-gray-600 hover:text-purple-600">
            Keranjang
        </a>
    @else
        <a href="{{ route('admin.concerts.create') }}"
           class="text-purple-600 font-semibold">
            + Tambah Konser
        </a>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="text-red-500 hover:underline">
            Logout
        </button>
    </form>
</div>
