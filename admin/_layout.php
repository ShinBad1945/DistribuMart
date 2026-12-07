<?php
// Kerangka halaman admin: sidebar navy + header biru.
// Pemakaian di tiap halaman:
//   admin_awal("Judul Halaman", "kunci_menu_aktif");
//   ... isi halaman ...
//   admin_akhir();

function admin_awal(string $judul, string $aktif): void
{
    $menu = [
        "UTAMA" => [
            ["dashboard", "Dashboard", "index.php", "M3 3h7v7H3z M14 3h7v7h-7z M14 14h7v7h-7z M3 14h7v7H3z"],
            ["produk", "Katalog Produk", "produk.php", "M21 8l-9-5-9 5v8l9 5 9-5V8z M3 8l9 5 9-5 M12 13v9"],
            ["kategori", "Kategori Produk", "kategori.php","M4 4h16v16H4z M8 8h8 M8 12h8 M8 16h5"],
            ["pesanan", "Pesanan", null, "M9 3h6v3H9z M7 5H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1h-2 M8 12h8 M8 16h5"],
            ["pelanggan", "Mitra Warung", null, "M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M22 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75"],
        ],
        "LOGISTIK & KEUANGAN" => [
            ["pengiriman", "Pengiriman", null, "M1 6h13v10H1z M14 9h4l3 3v4h-7z M5.5 20a2 2 0 1 0 0-4 2 2 0 0 0 0 4z M17.5 20a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"],
            ["tempo", "Tempo & Plafon", null, "M2 5h20v14H2z M2 10h20 M6 15h4"],
            ["transaksi", "Riwayat Transaksi", null, "M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z M9 8h6 M9 12h6"],
            ["laporan", "Laporan", null, "M4 20V10 M10 20V4 M16 20v-7 M22 20H2"],
        ],
        "SISTEM" => [
            ["pengaturan", "Pengaturan", null, "M4 6h10 M18 6h2 M4 12h2 M10 12h10 M4 18h12 M14 4v4 M8 10v4 M18 16v4"],
            ["keluar", "Keluar", "../logout.php", "M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4 M16 17l5-5-5-5 M21 12H9"],
        ],
    ];
    $nama = $_SESSION["nama_pengguna"] ?? "Admin";
    $kata = preg_split('/\s+/', trim($nama));
    $inisial = strtoupper(mb_substr($kata[0], 0, 1) . (isset($kata[1]) ? mb_substr($kata[1], 0, 1) : ""));
    $flash = ambil_flash();
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> - Admin DistribuMart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <style>
        .nav{width:100%;padding:22px 14px;display:flex;flex-direction:column;gap:2px}
        .nav .brand{display:flex;align-items:center;gap:12px;padding:0 8px 22px}
        .nav .brand .lg{width:44px;height:44px;border-radius:12px;background:#fff;display:flex;align-items:center;justify-content:center}
        .nav .brand img{width:34px;height:34px;object-fit:contain}
        .nav .brand b{font-size:19px;color:#fff;font-weight:800;display:block;line-height:1.15}
        .nav .brand b span{color:#16A085}
        .nav .brand small{font-size:12px;color:#A9BDD0;font-weight:600}
        .nav .grp{padding:16px 12px 6px;font-size:11px;font-weight:700;letter-spacing:.1em;color:#8FA8BF}
        .nav a{display:flex;align-items:center;gap:12px;min-height:44px;padding:0 12px;border-radius:10px;font-weight:700;color:#D4E0EB}
        .nav a svg{stroke:#B6C7D8}
        .nav a:hover{background:rgba(255,255,255,.08);color:#fff}
        .nav a.on{background:rgba(22,160,133,.22);color:#fff}
        .nav a.on svg{stroke:#2EC4A6}
        .nav a.soon:hover{background:none;color:#D4E0EB}
        .topbar{background:#244F86;color:#fff;min-height:64px;padding:10px 32px;display:flex;align-items:center;justify-content:space-between;gap:12px}
        .topbar .who{display:flex;align-items:center;gap:10px}
        .topbar .who small{display:block;color:#D3DEEE;font-size:12px}
        .topbar .av{width:40px;height:40px;border-radius:50%;background:#16A085;display:flex;align-items:center;justify-content:center;font-weight:800}
    </style>
</head>
<body>
<div class="shell">
    <div class="side">
        <nav class="nav" aria-label="Menu admin">
            <div class="brand">
                <div class="lg"><img src="../Bahan/Logo_Distribumart.png" alt="Logo DistribuMart"></div>
                <div><b>Distribu<span>Mart</span></b><small>Panel Admin</small></div>
            </div>
            <?php foreach ($menu as $grup => $items) : ?>
                <div class="grp"><?= e($grup) ?></div>
                <?php foreach ($items as [$kunci, $label, $url, $ikon]) : ?>
                    <a href="<?= $url ? e($url) : "#" ?>"
                       class="<?= $kunci === $aktif ? "on" : "" ?> <?= $url ? "" : "soon" ?>"
                       <?= $url ? "" : 'aria-disabled="true" title="Belum dibuat (tugas lanjutan)"' ?>>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= $ikon ?>"></path></svg>
                        <span><?= e($label) ?></span>
                    </a>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </nav>
    </div>
    <div class="main">
        <header class="topbar">
            <strong><?= e($judul) ?></strong>
            <div class="who">
                <div style="text-align:right;line-height:1.25"><b><?= e($nama) ?></b><small>Admin</small></div>
                <div class="av"><?= e($inisial) ?></div>
            </div>
        </header>
        <main class="content">
            <?php if ($flash) : ?>
                <div class="flash <?= $flash["tipe"] === "ok" ? "ok" : "err" ?>" role="status"><?= e($flash["pesan"]) ?></div>
            <?php endif; ?>
<?php
}

function admin_akhir(): void
{
    ?>
        </main>
    </div>
</div>
</body>
</html>
<?php
}
