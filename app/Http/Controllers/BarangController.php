<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{

    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('item_code', 'LIKE', $search)
                  ->orWhere('item_name', 'LIKE', $search)
                  ->orWhere('category', 'LIKE', $search);
            });
        }

        $barangs = $query->latest()->paginate(10)->withQueryString();
        return view('barangs.index', compact('barangs'));
    }


    public function create()
    {
        return view('barangs.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'item_code' => 'required|string|max:255|unique:items,item_code',
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        Barang::create($request->all());

        return redirect()->route('barangs.index')
                         ->with('success', 'Barang berhasil ditambahkan.');
    }


    public function show(Barang $barang)
    {
        return view('barangs.show', compact('barang'));
    }


    public function edit(Barang $barang)
    {
        return view('barangs.edit', compact('barang'));
    }


    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'item_code' => 'required|string|max:255|unique:items,item_code,' . $barang->id,
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $barang->update($request->all());

        return redirect()->route('barangs.index')
                         ->with('success', 'Barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barangs.index')
                         ->with('success', 'Barang berhasil dihapus.');
    }
}
