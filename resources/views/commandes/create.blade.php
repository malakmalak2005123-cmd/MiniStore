<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Commande') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('commandes.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="client_id" class="block text-gray-700 text-sm font-bold mb-2">Client:</label>
                            <select name="client_id" id="client_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                <option value="">Select a Client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <h4 class="block text-gray-700 text-sm font-bold mb-2">Products:</h4>
                            @if($products->isEmpty())
                                <p class="text-red-500">No products available in stock.</p>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="min-w-full leading-normal">
                                        <thead>
                                            <tr>
                                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Select</th>
                                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Product</th>
                                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Price</th>
                                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Available</th>
                                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Quantity</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($products as $product)
                                                <tr>
                                                    <td class="px-5 py-2 border-b border-gray-200 bg-white">
                                                        <input type="checkbox" name="products[]" value="{{ $product->id }}" class="form-checkbox h-5 w-5 text-blue-600">
                                                    </td>
                                                    <td class="px-5 py-2 border-b border-gray-200 bg-white">{{ $product->name }}</td>
                                                    <td class="px-5 py-2 border-b border-gray-200 bg-white">${{ number_format($product->price, 2) }}</td>
                                                    <td class="px-5 py-2 border-b border-gray-200 bg-white">{{ $product->quantity }}</td>
                                                    <td class="px-5 py-2 border-b border-gray-200 bg-white">
                                                        <input type="number" name="quantities[{{ $product->id }}]" min="1" max="{{ $product->quantity }}" class="shadow border rounded w-20 py-1 px-2 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Qty">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                            @error('products')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between mt-6">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" {{ $products->isEmpty() ? 'disabled' : '' }}>
                                Create Commande
                            </button>
                            <a href="{{ route('commandes.index') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
