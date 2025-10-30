<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Logged In Message --}}
            <div class="bg-white shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-700 text-lg font-medium">
                    🎉 {{ __("You're logged in!") }}
                </div>
            </div>

            {{-- Add Product Form --}}
            <div class="bg-white shadow-lg sm:rounded-lg p-8" style="padding: 38px">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-3">
                    🛒 Add New Product
                </h2>

                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Product Name</label>
                        <input type="text" name="name"
                               class="border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-md p-3 w-full transition duration-200"
                               placeholder="Enter product name" required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Description</label>
                        <textarea name="description"
                                  class="border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-md p-3 w-full h-32 transition duration-200"
                                  placeholder="Write a short description..."></textarea>
                    </div>

                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Price ($)</label>
                        <input type="number" step="0.01" name="price"
                               class="border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-md p-3 w-full transition duration-200"
                               placeholder="0.00" required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Product Image</label>
                        <input type="file" name="image"
                               class="border border-gray-300 rounded-md p-3 w-full file:mr-4 file:py-2 file:px-4 file:rounded file:border-0
                                      file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition duration-200">
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 font-semibold px-6 py-3 rounded-md transition duration-200 shadow">
                            ➕ Add Product
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
