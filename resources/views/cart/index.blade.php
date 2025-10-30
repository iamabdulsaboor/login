<x-app-layout>
    <div class="max-w-4xl mx-auto mt-6 bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-4">Your Cart</h2>

        @foreach($cartItems as $item)
            <div class="flex justify-between items-center border-b py-2">
                <div>
                    <p class="font-semibold">{{ $item->name }}</p>
                    <p class="text-gray-500">${{ $item->price }}</p>
                </div>
                <a href="{{ route('cart.remove', $item->id) }}" class="text-red-600">Remove</a>
            </div>
        @endforeach

        <div class="text-right mt-4">
            <p class="font-semibold">Total: ${{ Cart::session(auth()->id())->getTotal() }}</p>
            <a href="{{ route('cart.clear') }}" class="text-sm text-red-600">Clear Cart</a>
        </div>
    </div>
</x-app-layout>
