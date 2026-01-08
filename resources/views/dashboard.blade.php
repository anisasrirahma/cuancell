@extends('layouts.app')

@section('content')

<style>
.dashboard-card {
    background: linear-gradient(135deg, #ffffff, #ecfeff);
    border-radius: 18px;
    padding: 20px;
    box-shadow: 0 10px 22px rgba(0,0,0,.12);
    transition: all .3s ease;
    border-left: 6px solid #0bb3a7;
}

.dashboard-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 30px rgba(0,0,0,.18);
}

.dashboard-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    background: linear-gradient(135deg, #0bb3a7, #12cfc0);
    color: #fff;
}

.stat-value {
    font-size: 24px;
    font-weight: bold;
    color: #0f766e;
}

.stat-label {
    font-size: 14px;
    color: #555;
}
</style>

<!-- WELCOME -->
<div class="row g-4 mb-4">

    <div class="col-md-12">
        <div class="dashboard-card">
            <div class="d-flex align-items-start gap-3">

                <div class="dashboard-icon">👋</div>

                <div>
                    <h5 class="mb-1">
                        Selamat Datang, <strong>{{ auth()->user()->name }}</strong>
                    </h5>

                    <p class="mb-2 text-muted">
                        Anda berhasil login ke Sistem Informasi Penjualan <strong>CuanCell</strong>.
                    </p>

                    <div class="fst-italic">
                        💡 "Data yang rapi hari ini adalah cuan yang pasti di masa depan."
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<!-- STAT GRID -->
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <a href="/produk" class="text-decoration-none text-dark">
            <div class="dashboard-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="dashboard-icon">📦</div>
                    <div>
                        <div class="stat-value">{{ $totalProduk }}</div>
                        <div class="stat-label">Total Produk</div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="/pelanggan" class="text-decoration-none text-dark">
            <div class="dashboard-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="dashboard-icon">👤</div>
                    <div>
                        <div class="stat-value">{{ $totalPelanggan }}</div>
                        <div class="stat-label">Total Pelanggan</div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="/transaksi" class="text-decoration-none text-dark">
            <div class="dashboard-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="dashboard-icon">🧾</div>
                    <div>
                        <div class="stat-value">{{ $totalTransaksi }}</div>
                        <div class="stat-label">Total Transaksi</div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="/transaksi" class="text-decoration-none text-dark">
            <div class="dashboard-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="dashboard-icon">💰</div>
                    <div>
                        <div class="stat-value">
                            Rp {{ number_format($totalPendapatan,0,',','.') }}
                        </div>
                        <div class="stat-label">Total Pendapatan</div>
                    </div>
                </div>
            </div>
        </a>
    </div>

</div>

<!-- INFO -->
<div class="row g-4">

    <div class="col-md-8">
        <div class="dashboard-card">
            <h6 class="mb-3">Aktivitas Terbaru</h6>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">🟢 Login berhasil sebagai <b>{{ auth()->user()->name }}</b></li>
                <li class="list-group-item">📦 Sistem siap mengelola produk</li>
                <li class="list-group-item">👤 Data pelanggan dapat ditambahkan</li>
                <li class="list-group-item">💰 Transaksi penjualan siap dicatat</li>
            </ul>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card">
            <h6 class="mb-3">Informasi Sistem</h6>
            <table class="table table-sm mb-0">
                <tr>
                    <td>Status Login</td>
                    <td class="text-success fw-bold">Aktif</td>
                </tr>
                <tr>
                    <td>User</td>
                    <td>{{ auth()->user()->name }}</td>
                </tr>
                <tr>
                    <td>Role</td>
                    <td>Admin</td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>{{ now()->translatedFormat('d F Y') }}</td>
                </tr>
            </table>
        </div>
    </div>

</div>

@endsection
