@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white fw-bold">
        ✏️ Edit Pelanggan
    </div>

    <div class="card-body">

        <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Pelanggan</label>
                <input type="text"
                       name="nama"
                       value="{{ $pelanggan->nama }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">No HP</label>
                <input type="text"
                       name="no_hp"
                       value="{{ $pelanggan->no_hp }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          rows="3"
                          required>{{ $pelanggan->alamat }}</textarea>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-success px-4">
                    🔄 Update
                </button>

                <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                    ↩ Batal
                </a>
            </div>

        </form>

    </div>
</div>
@endsection
