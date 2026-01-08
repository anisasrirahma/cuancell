<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with('produk','pelanggan')->get();
        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $produk = Produk::all();
        $pelanggan = Pelanggan::all();
        return view('transaksi.create', compact('produk','pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required',
            'pelanggan_id' => 'required',
            'qty' => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $total = $produk->harga * $request->qty;

        Transaksi::create([
            'produk_id' => $request->produk_id,
            'pelanggan_id' => $request->pelanggan_id,
            'qty' => $request->qty,
            'total' => $total,
        ]);

        return redirect()->route('transaksi.index')->with('success','Transaksi berhasil');
    }

    // ================= EDIT TRANSAKSI =================

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $produk = Produk::all();
        $pelanggan = Pelanggan::all();

        return view('transaksi.edit', compact('transaksi','produk','pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'produk_id' => 'required',
            'pelanggan_id' => 'required',
            'qty' => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $total = $produk->harga * $request->qty;

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'produk_id' => $request->produk_id,
            'pelanggan_id' => $request->pelanggan_id,
            'qty' => $request->qty,
            'total' => $total,
        ]);

        return redirect()->route('transaksi.index')->with('success','Transaksi berhasil diupdate');
    }

    // ================= DELETE =================

    public function destroy($id)
    {
        Transaksi::destroy($id);
        return redirect()->route('transaksi.index');
    }
}
