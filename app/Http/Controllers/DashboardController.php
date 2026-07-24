<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\Barang;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalStok = Barang::sum('stock');
        $totalAset = Barang::all()->sum(
            fn($barang) => $barang->stock * $barang->price
        );

        return view('dashboard', compact('totalBarang', 'totalStok', 'totalAset'));
    }
}