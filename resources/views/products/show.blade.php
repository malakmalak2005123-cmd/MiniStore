<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Product Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-auto rounded-lg shadow-md">
                            @else
                                <div class="w-full h-64 bg-gray-200 flex items-center justify-center rounded-lg">
                                    <span class="text-gray-500">No Image Available</span>
                                </div>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">{{ $product->category->name }}</p>
                            <p class="text-xl font-semibold text-blue-600 mb-4">${{ number_format($product->price, 2) }}</p>

                            <div class="mb-4">
                                <h4 class="font-bold mb-1">Description:</h4>
                                <p class="text-gray-700 dark:text-gray-300">{{ $product->description ?? 'No description provided.' }}</p>
                            </div>

                            <div class="mb-6">
                                <span class="bg-gray-200 text-gray-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded dark:bg-gray-700 dark:text-gray-300">
                                    Stock: {{ $product->quantity }}
                                </span>
                            </div>

                            <div class="flex space-x-4">
                                <a href="{{ route('products.edit', $product->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Edit Product
                                </a>
                                <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                    Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
