<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Commande Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6">
                        <h3 class="text-xl font-bold mb-2">Commande #{{ $commande->id }}</h3>
                        <p class="text-gray-600">Client: <span class="font-semibold">{{ $commande->client->name }}</span> ({{ $commande->client->email }})</p>
                        <p class="text-gray-600">Date: {{ $commande->created_at->format('Y-m-d H:i') }}</p>
                    </div>

                    <h4 class="font-bold text-lg mb-4">Items</h4>
                    <div class="overflow-x-auto mb-6">
                        <table class="min-w-full leading-normal">
                            <thead>
                                <tr>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Product</th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Price (Unit)</th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Quantity</th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($commande->products as $product)
                                    <tr>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $product->name }}</td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">${{ number_format($product->price, 2) }}</td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $product->pivot->quantity }}</td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">${{ number_format($product->price * $product->pivot->quantity, 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="3" class="px-5 py-5 border-b border-gray-200 bg-gray-50 text-right font-bold text-gray-700">Total:</td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-gray-50 font-bold text-gray-900">${{ number_format($commande->total, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex space-x-4">
                        <a href="{{ route('commandes.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                        <form action="{{ route('commandes.destroy', $commande->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Delete Commande</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
