@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white fw-bold">
        ➕ Tambah Produk
    </div>

    <div class="card-body">

        <form action="{{ route('produk.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text"
                       name="nama_produk"
                       class="form-control"
                       placeholder="Contoh: Pulsa Telkomsel"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Harga</label>
                <input type="text"
                       name="harga"
                       class="form-control"
                       placeholder="Contoh: 500.000"
                       onkeyup="formatRibuan(this)"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number"
                       name="stok"
                       class="form-control"
                       placeholder="Masukkan jumlah stok"
                       required>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-success px-4">
                    💾 Simpan
                </button>

                <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                    ↩ Kembali
                </a>
            </div>
        </form>

    </div>
</div>

<script>
function formatRibuan(el) {
    let value = el.value.replace(/\./g, '');
    if (!isNaN(value)) {
        el.value = new Intl.NumberFormat('id-ID').format(value);
    }
}
</script>
@endsection
