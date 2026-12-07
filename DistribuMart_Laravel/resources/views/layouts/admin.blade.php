
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Admin DistribuMart</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <style>
        .nav {
            width: 100%;
            padding: 22px 14px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .nav .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 22px;
        }

        .nav .brand .lg {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav .brand img {
            width: 34px;
            height: 34px;
            object-fit: contain;
        }

        .nav .brand b {
            font-size: 19px;
            color: #fff;
            font-weight: 800;
            display: block;
            line-height: 1.15;
        }

        .nav .brand b span {
            color: #16A085;
        }

        .nav .brand small {
            font-size: 12px;
            color: #A9BDD0;
            font-weight: 600;
        }

        .nav .grp {
            padding: 16px 12px 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .1em;
            color: #8FA8BF;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            padding: 0 12px;
            border-radius: 10px;
            font-weight: 700;
            color: #D4E0EB;
        }

        .nav a svg {
            stroke: #B6C7D8;
        }

        .nav a:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        .nav a.on {
            background: rgba(22,160,133,.22);
            color: #fff;
        }

        .nav a.on svg {
            stroke: #2EC4A6;
        }

        .nav a.soon {
            opacity: .55;
            cursor: default;
        }

        .topbar {
            background: #244F86;
            color: #fff;
            min-height: 64px;
            padding: 10px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .topbar .who {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar .who small {
            display: block;
            color: #D3DEEE;
            font-size: 12px;
        }

        .topbar .av {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #16A085;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }
    </style>
</head>

<body>
<div class="shell">

    <div class="side">
        <nav class="nav" aria-label="Menu admin">

            <div class="brand">
                <div class="lg">
                    <img src="{{ asset('images/Logo_Distribumart.png') }}" alt="Logo DistribuMart">
                </div>

                <div>
                    <b>Distribu<span>Mart</span></b>
                    <small>Panel Admin</small>
                </div>
            </div>

            <div class="grp">UTAMA</div>

            <a href="#" class="soon">
                <span>▦</span>
                Dashboard
            </a>

            <a href="#" class="soon">
                <span>⬡</span>
                Katalog Produk
            </a>

            <a href="{{ route('categories.index') }}"
               class="{{ request()->routeIs('categories.*') ? 'on' : '' }}">
                <span>▤</span>
                Kategori Produk
            </a>

            <a href="#" class="soon"><span>▣</span> Pesanan</a>
            <a href="#" class="soon"><span>♙</span> Mitra Warung</a>

            <div class="grp">LOGISTIK & KEUANGAN</div>

            <a href="#" class="soon"><span>▱</span> Pengiriman</a>
            <a href="#" class="soon"><span>▤</span> Tempo & Plafon</a>
            <a href="#" class="soon"><span>▧</span> Riwayat Transaksi</a>
            <a href="#" class="soon"><span>▥</span> Laporan</a>

            <div class="grp">SISTEM</div>

            <a href="#" class="soon"><span>⚙</span> Pengaturan</a>
            <a href="#" class="soon"><span>⇥</span> Keluar</a>

        </nav>
    </div>

    <div class="main">

        <header class="topbar">
            <strong>@yield('page-heading', 'Dashboard')</strong>

            <div class="who">
                <div style="text-align:right;line-height:1.25">
                    <b>Administrator</b>
                    <small>Admin</small>
                </div>

                <div class="av">A</div>
            </div>
        </header>

        <main class="content">

            @if(session('success'))
                <div class="flash ok" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="flash err" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>
    </div>

</div>
</body>
</html>
