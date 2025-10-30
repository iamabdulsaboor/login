<x-app-layout>
    <div class="max-w-7xl mx-auto mt-6 grid grid-cols-3 gap-6">
        @foreach($products as $product)
            <div class="bg-white rounded-lg shadow p-4">
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-48 object-cover rounded">
                @endif
                <h3 class="text-lg font-semibold mt-2">{{ $product->name }}</h3>
                <p class="text-gray-700">${{ $product->price }}</p>
                <a href="{{ route('cart.add', $product->id) }}"
                   class="bg-blue-600 text-white px-4 py-2 mt-2 inline-block rounded hover:bg-blue-700">
                   Add to Cart
                </a>
            </div>
        @endforeach
    </div>
        <div class="p-6">
        <h2 class="text-2xl font-bold mb-4">All Products</h2>

        <div class="grid grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="border p-4 rounded shadow">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-40 object-cover mb-3">
                    @endif
                    <h3 class="font-bold">{{ $product->name }}</h3>
                    <p class="text-gray-600">₨{{ $product->price }}</p>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-2">
                        @csrf
                        <button class="bg-green-600 text-white px-3 py-1 rounded">Add to Cart</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>  
</x-app-layout>
