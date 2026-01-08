@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white fw-bold">
        ✏️ Edit Transaksi
    </div>

    <div class="card-body">

        <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Pelanggan --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Pelanggan</label>
                <select name="pelanggan_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id }}"
                            {{ $transaksi->pelanggan_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Produk --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Produk</label>
                <select name="produk_id" class="form-select" required>
                    @foreach($produk as $pr)
                        <option value="{{ $pr->id }}"
                            {{ $transaksi->produk_id == $pr->id ? 'selected' : '' }}>
                            {{ $pr->nama_produk }} (Rp {{ number_format($pr->harga,0,',','.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Qty --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah (Qty)</label>
                <input type="number"
                       name="qty"
                       class="form-control"
                       value="{{ $transaksi->qty }}"
                       min="1"
                       required>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-success px-4">
                    💾 Update
                </button>

                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                    ↩ Kembali
                </a>
            </div>

        </form>

    </div>
</div>
@endsection
