<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="row g-4 mb-4">
            <!-- Total Barang -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title text-muted">Total Jenis Barang</h5>
                        <p class="card-text display-6 fw-bold text-primary">{{ $totalBarang }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Stok -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title text-muted">Total Stok Barang</h5>
                        <p class="card-text display-6 fw-bold text-success">{{ $totalStok ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Aset -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title text-muted">Total Nilai Aset</h5>
                        <p class="card-text display-6 fw-bold text-warning">Rp {{ number_format($totalAset, 2, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <p class="mb-0">Selamat datang di Dashboard Inventaris Barang!</p>
            </div>
        </div>
    </div>
</x-app-layout>
