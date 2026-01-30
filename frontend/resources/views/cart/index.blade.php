@extends('layouts.main')

@section('content')


<div class="max-w-4xl mx-auto px-6">

    <div class="bg-white rounded-2xl shadow p-10">

        <h1 class="text-3xl font-semibold text-purple-800 text-center mb-2">
            Keranjang Tiket
        </h1>
        <p class="text-gray-500 text-center mb-8">
            Tiket yang siap kamu checkout
        </p>

        @if(count($cart) === 0)
            <p class="text-center text-gray-500">
                Keranjang masih kosong
            </p>
        @else
            <div class="space-y-4">
                @php $total = 0; @endphp

                @foreach($cart as $item)
                    @php $total += $item['subtotal']; @endphp

                    <div class="border rounded-xl p-5 flex justify-between items-center">
                        <div>
                            <h2 class="font-semibold text-purple-800">
                                {{ $item['title'] }}
                            </h2>
                            <p class="text-sm text-gray-500">
                                {{ $item['qty'] }} tiket × Rp {{ number_format($item['price']) }}
                            </p>
                        </div>
                        <div class="font-semibold text-purple-800">
                            Rp {{ number_format($item['subtotal']) }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="border-t mt-8 pt-6 flex justify-between items-center">
                <span class="text-lg font-semibold text-purple-800">
                    Total
                </span>
                <span class="text-lg font-semibold text-purple-600">
                    Rp {{ number_format($total) }}
                </span>
            </div>

            <div class="flex justify-between mt-8">
                <a href="{{ route('concerts.index') }}"
                   class="text-purple-600 hover:underline">
                    ← Kembali ke Konser
                </a>

                <a href="{{ route('payment.index') }}"
                   class="bg-purple-600 text-red px-6 py-3 rounded-lg hover:bg-purple-700">
                    Checkout
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
