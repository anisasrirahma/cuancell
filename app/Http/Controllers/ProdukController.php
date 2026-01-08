<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
{
    Produk::create([
        'nama_produk' => $request->nama_produk,
        'harga' => str_replace('.', '', $request->harga),
        'stok' => $request->stok
    ]);

    return redirect()->route('produk.index');
}


    public function edit(Produk $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
{
    $produk = Produk::findOrFail($id);

    $produk->update([
        'nama_produk' => $request->nama_produk,
        'harga' => str_replace('.', '', $request->harga),
        'stok' => $request->stok
    ]);

    return redirect()->route('produk.index');
}

    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()->route('produk.index')
                         ->with('success', 'Produk berhasil dihapus');
    }
}
