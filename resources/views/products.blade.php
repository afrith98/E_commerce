<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add New Product</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white p-6 rounded shadow">


                <form action="{{route('product.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium">Product Name</label>
                        <input type="text" name="name" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Description</label>
                        <textarea name="description" rows="4" class="w-full border rounded p-2"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Product Images (multiple)</label>
                        <input type="file" name="image[]" multiple class="w-full border rounded p-2">
                    </div>


                    <div class="mb-4">
                        <label class="block font-medium">Price</label>
                        <input type="number" name="price" step="0.01" class="w-full border rounded p-2" required>
                    </div>



                    <div class="mb-4">
                        <label class="block font-medium">Stock</label>
                        <input type="number" name="stock" class="w-full border rounded p-2" required>
                    </div>



                    <div class="mt-6">

                        <button type="submit" class="btn btn-secondary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>