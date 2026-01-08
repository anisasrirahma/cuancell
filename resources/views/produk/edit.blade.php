@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white fw-bold">
        ✏️ Edit Produk
    </div>

    <div class="card-body">

        <form action="{{ route('produk.update',$produk->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text"
                       name="nama_produk"
                       value="{{ $produk->nama_produk }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Harga</label>
                <input type="text"
                       name="harga"
                       class="form-control"
                       value="{{ number_format($produk->harga, 0, ',', '.') }}"
                       onkeyup="formatRibuan(this)"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number"
                       name="stok"
                       value="{{ $produk->stok }}"
                       class="form-control"
                       required>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-success px-4">
                    🔄 Update
                </button>

                <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                    ↩ Batal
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
