<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add New Product
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block mb-1">Name:</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="border px-2 py-1 w-full" required>
                        @error('name') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Price:</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="border px-2 py-1 w-full" required>
                        @error('price') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Quantity:</label>
                        <input type="number" name="quantity" value="{{ old('quantity') }}" class="border px-2 py-1 w-full" required>
                        @error('quantity') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Add Product</button>
                    <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Cancel</a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
