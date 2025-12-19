<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin {{ auth()->user()->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-6">

                {{-- Welcome message --}}
                <div class="text-lg font-medium text-gray-700">
                    Welcome {{ auth()->user()->name }}!
                </div>

                {{-- Manage Products button --}}
                <div>
                    <a href="{{ route('products.index') }}" 
                       class="inline-block px-6 py-3 bg-blue-500 text-black font-semibold rounded-lg shadow hover:bg-blue-600 transition duration-200">
                        Manage Products
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
