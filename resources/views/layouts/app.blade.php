<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CuanCell</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(180deg, #e6fffb, #f0fdfa);
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar-cuan {
            background: linear-gradient(135deg, #0bb3a7, #12cfc0);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        /* BRAND */
        .cuancell-brand {
            font-weight: 900;
            font-size: 22px;
            color: #fde047 !important;
            letter-spacing: 1px;
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #fde047 !important;
        }

        .btn-logout {
            background: linear-gradient(135deg, #fde047, #facc15);
            border: none;
            color: #333;
            font-weight: bold;
            padding: 6px 16px;
            border-radius: 10px;
        }

        .btn-logout:hover {
            background: linear-gradient(135deg, #facc15, #fde047);
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-cuan">
    <div class="container">

        <!-- KIRI : BRAND -->
        <a class="navbar-brand cuancell-brand" href="/dashboard">
            CuanCell
        </a>

        <!-- KANAN : MENU + LOGOUT -->
        <div class="d-flex align-items-center ms-auto gap-4">

            <ul class="navbar-nav flex-row gap-3">
                <li class="nav-item">
                    <a class="nav-link" href="/dashboard">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/produk">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/pelanggan">Pelanggan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/transaksi">Transaksi</a>
                </li>
            </ul>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-logout">
                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
