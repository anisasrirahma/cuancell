@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white fw-bold">
        ➕ Tambah Transaksi
    </div>

    <div class="card-body">

        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Pelanggan</label>
                <select name="pelanggan_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Produk</label>
                <select name="produk_id" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($produk as $p)
                        <option value="{{ $p->id }}">
                            {{ $p->nama_produk }} (Rp {{ number_format($p->harga,0,',','.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah (Qty)</label>
                <input type="number"
                       name="qty"
                       class="form-control"
                       min="1"
                       placeholder="Masukkan jumlah"
                       required>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-success px-4">
                    💾 Simpan
                </button>

                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                    ↩ Batal
                </a>
            </div>

        </form>

    </div>
</div>
@endsection
