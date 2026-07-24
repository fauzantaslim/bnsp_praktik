<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0">
            {{ __('Daftar Barang') }}
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row mb-3 align-items-center">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="d-flex gap-2">
                            <a href="{{ route('barangs.create') }}" class="btn btn-primary">
                                Tambah Barang
                            </a>
                            <a href="{{ route('barangs.pdf') }}" target="_blank" class="btn btn-danger d-flex align-items-center">
                                <svg class="me-1" style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <form action="{{ route('barangs.index') }}" method="GET" class="d-inline-block w-100" style="max-width: 300px;">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Cari barang..." value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit">Cari</button>
                                @if(request('search'))
                                    <a href="{{ route('barangs.index') }}" class="btn btn-outline-danger">X</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barangs as $index => $barang)
                                <tr class="text-center">
                                    <td>{{ $barangs->firstItem() + $index }}</td>
                                    <td>{{ $barang->item_code }}</td>
                                    <td>{{ $barang->item_name }}</td>
                                    <td>{{ $barang->category }}</td>
                                    <td>{{ $barang->stock }}</td>
                                    <td>Rp {{ number_format($barang->price, 2, ',', '.') }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('barangs.show', $barang->id) }}" class="btn btn-sm btn-success">Detail</a>
                                            <a href="{{ route('barangs.edit', $barang->id) }}" class="btn btn-sm btn-warning text-dark fw-semibold">Edit</a>
                                            <form action="{{ route('barangs.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">Tidak ada data barang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $barangs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
