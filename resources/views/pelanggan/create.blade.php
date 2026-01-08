@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white fw-bold">
        👤 Tambah Pelanggan
    </div>

    <div class="card-body">

        <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Pelanggan</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       placeholder="Masukkan nama pelanggan"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">No HP</label>
                <input type="text"
                       name="no_hp"
                       class="form-control"
                       placeholder="Contoh: 081234567890"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          rows="3"
                          placeholder="Masukkan alamat pelanggan"
                          required></textarea>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-success px-4">
                    💾 Simpan
                </button>

                <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                    ↩ Batal
                </a>
            </div>

        </form>

    </div>
</div>
@endsection
