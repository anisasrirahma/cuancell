@extends('layouts.app')

@section('content')

<div class="card shadow-lg border-0" style="border-radius:16px">

    {{-- HEADER --}}
    <div class="card-header d-flex justify-content-between align-items-center"
         style="background:linear-gradient(135deg,#0bb3a7,#12cfc0);
                color:white;
                border-radius:16px 16px 0 0">

        <h5 class="mb-0 fw-semibold">
            📦 Data Produk
        </h5>

        <a href="{{ route('produk.create') }}"
           class="btn btn-light fw-semibold"
           style="border-radius:10px">
            + Tambah Produk
        </a>
    </div>

    {{-- BODY --}}
    <div class="card-body">

        <table class="table align-middle text-center"
               style="border-collapse:separate;border-spacing:0 8px">

            <thead>
                <tr style="background:#ecfeff">
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @foreach($produk as $p)
                <tr style="
                    background:white;
                    box-shadow:0 6px 16px rgba(0,0,0,0.08);
                    border-radius:12px;
                    transition:0.2s">

                    <td>{{ $loop->iteration }}</td>

                    <td class="fw-semibold">
                        {{ $p->nama_produk }}
                    </td>

                    <td class="fw-semibold text-success">
                        Rp {{ number_format($p->harga,0,',','.') }}
                    </td>

                    <td>
                        <span class="badge px-3 py-2"
                              style="background:#dcfce7;color:#166534;border-radius:999px">
                            {{ $p->stok }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('produk.edit',$p->id) }}"
                           class="btn btn-warning btn-sm fw-semibold"
                           style="border-radius:8px">
                            Edit
                        </a>

                        <form action="{{ route('produk.destroy',$p->id) }}"
                              method="POST"
                              style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm fw-semibold"
                                    style="border-radius:8px"
                                    onclick="return confirm('Yakin hapus produk?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>

        </table>

    </div>
</div>

@endsection
