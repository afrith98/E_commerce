<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Your Cart') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                <div class="mb-4 text-green-600 font-semibold">
                    {{ session('success') }}
                </div>
                @endif

                @if(!empty($cart))
                <table class="w-full text-left border">
                    <thead>
                        <tr class="border-b">
                            <th class="p-2">Image</th>
                            <th class="p-2">Product</th>
                            <th class="p-2">Quantity</th>
                            <th class="p-2">Price</th>
                            <th class="p-2">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart as $id => $item)
                        <tr class="border-b">
                            <td class="p-2">
                                @if($item['image'])
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}"
                                    class="w-16 h-16 object-cover rounded">
                                @endif
                            </td>
                            <td class="p-2">{{ $item['name'] }}</td>
                            <td class="p-2">{{ $item['quantity'] }}</td>
                            <td class="p-2">${{ number_format($item['price'], 2) }}</td>
                            <td class="p-2">${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-6 flex justify-between items-center">
                    <a href="{{ route('cart.clear') }}"
                        class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 text-sm">
                        Clear Cart
                    </a>
                    <a href="{{route('dashboard')}}"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                        Continue Shopping
                    </a>
                </div>
                @else
                <p class="text-gray-500">Your cart is empty.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>