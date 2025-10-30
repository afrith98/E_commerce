<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in as") }} <b>{{ Auth::user()->role }}</b>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Available Products</h3>


                    @if(session('success'))
                    <div class="mb-4 text-green-600 font-semibold">
                        {{ session('success') }}
                    </div>
                    @endif

                    @if(isset($products) && $products->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        @foreach($products as $product)
                        <div class="border rounded-lg p-4 shadow hover:shadow-lg transition">
                            <h4 class="font-bold text-lg mb-2">{{ $product->name }}</h4>
                            <p class="text-gray-600 text-sm mb-3">{{ $product->description }}</p>
                            <p class="text-gray-600 text-sm mb-3">{{ $product->stock }}</p>
                            <p class="text-green-600 font-semibold mb-3">${{ number_format($product->price, 2) }}</p>

                            @if(!empty($product->image))
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-full h-40 object-cover rounded-md mb-3">
                            @endif


                            @if(Auth::user()->role === 'customer')
                            <a href="{{ route('cart.add', $product->id) }}"
                                class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                                Add to Cart
                            </a>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-gray-500">No products found.</p>
                    @endif
                </div>
            </div>


            @if(Auth::user()->role === 'customer')
            <div class="text-right">
                <a href="{{ route('cart.index') }}"
                    class="inline-block mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">
                    View Cart
                </a>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>