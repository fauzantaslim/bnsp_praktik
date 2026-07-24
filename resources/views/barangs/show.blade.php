<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4 border-b pb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Kode Barang:</label>
                        <p class="text-gray-900 text-lg">{{ $barang->item_code }}</p>
                    </div>

                    <div class="mb-4 border-b pb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Barang:</label>
                        <p class="text-gray-900 text-lg">{{ $barang->item_name }}</p>
                    </div>

                    <div class="mb-4 border-b pb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
                        <p class="text-gray-900 text-lg">{{ $barang->category }}</p>
                    </div>

                    <div class="mb-4 border-b pb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Stok:</label>
                        <p class="text-gray-900 text-lg">{{ $barang->stock }}</p>
                    </div>

                    <div class="mb-4 border-b pb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Harga:</label>
                        <p class="text-gray-900 text-lg">Rp {{ number_format($barang->price, 2, ',', '.') }}</p>
                    </div>

                    <div class="flex items-center space-x-4 mt-6">
                        <a href="{{ route('barangs.edit', $barang->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Edit
                        </a>
                        <a href="{{ route('barangs.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
