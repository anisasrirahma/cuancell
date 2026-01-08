@extends('layouts.app')

@section('content')

<div class="card shadow-lg border-0" style="border-radius:16px">

    {{-- HEADER --}}
    <div class="card-header d-flex justify-content-between align-items-center"
         style="background:linear-gradient(135deg,#0bb3a7,#12cfc0);
                color:white;
                border-radius:16px 16px 0 0">

        <h5 class="mb-0 fw-semibold">
            💰 Data Transaksi
        </h5>

        <a href="{{ route('transaksi.create') }}"
           class="btn btn-light fw-semibold"
           style="border-radius:10px">
            + Tambah Transaksi
        </a>
    </div>

    {{-- BODY --}}
    <div class="card-body">

        <table class="table align-middle text-center"
               style="border-collapse:separate;border-spacing:0 8px">

            <thead>
                <tr style="background:#ecfeff">
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @foreach($transaksi as $t)
                <tr style="
                    background:white;
                    box-shadow:0 6px 16px rgba(0,0,0,0.08);
                    border-radius:12px;
                    transition:0.2s">

                    <td>{{ $loop->iteration }}</td>

                    <td class="fw-semibold">
                        {{ $t->pelanggan->nama ?? '-' }}
                    </td>

                    <td>
                        <span class="badge px-3 py-2"
                              style="background:#e0f2fe;color:#0369a1;border-radius:999px">
                            {{ $t->produk->nama_produk }}
                        </span>
                    </td>

                    <td>
                        <span class="badge px-3 py-2"
                              style="background:#fef9c3;color:#92400e;border-radius:999px">
                            {{ $t->qty }}
                        </span>
                    </td>

                    <td class="fw-bold text-success">
                        Rp {{ number_format($t->total,0,',','.') }}
                    </td>

                    <td>
                        <a href="{{ route('transaksi.edit',$t->id) }}"
                           class="btn btn-warning btn-sm fw-semibold"
                           style="border-radius:8px">
                            Edit
                        </a>

                        <form action="{{ route('transaksi.destroy',$t->id) }}"
                              method="POST"
                              style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm fw-semibold"
                                    style="border-radius:8px"
                                    onclick="return confirm('Yakin hapus transaksi?')">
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
