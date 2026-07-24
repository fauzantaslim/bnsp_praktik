<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0">
            {{ __('Edit Barang') }}
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-sm mx-auto" style="max-width: 800px;">
            <div class="card-body">
                <form action="{{ route('barangs.update', $barang->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="item_code" class="form-label fw-bold">Kode Barang</label>
                        <input type="text" name="item_code" id="item_code" value="{{ old('item_code', $barang->item_code) }}" class="form-control @error('item_code') is-invalid @enderror">
                        @error('item_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="item_name" class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="item_name" id="item_name" value="{{ old('item_name', $barang->item_name) }}" class="form-control @error('item_name') is-invalid @enderror">
                        @error('item_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label fw-bold">Kategori</label>
                        <input type="text" name="category" id="category" value="{{ old('category', $barang->category) }}" class="form-control @error('category') is-invalid @enderror">
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label fw-bold">Stok</label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', $barang->stock) }}" class="form-control @error('stock') is-invalid @enderror">
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="price" class="form-label fw-bold">Harga</label>
                        <input type="number" name="price" id="price" step="0.01" value="{{ old('price', $barang->price) }}" class="form-control @error('price') is-invalid @enderror">
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn-warning px-4 text-dark fw-semibold">Update</button>
                        <a href="{{ route('barangs.index') }}" class="text-decoration-none text-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
