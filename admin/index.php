
<?php
require_once __DIR__ . "/_auth.php";
require_once __DIR__ . "/_layout.php";

// Mengambil statistik dari database existing
$totalProduk = (int) $pdo->query(
    "SELECT COUNT(*) FROM products"
)->fetchColumn();

$totalKategori = (int) $pdo->query(
    "SELECT COUNT(*) FROM categories"
)->fetchColumn();

$totalPelanggan = (int) $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'pelanggan'"
)->fetchColumn();

// Stok menipis: stok 10 atau kurang
$stokTipis = $pdo->query(
    "SELECT p.nama_produk, p.stok, c.nama_kategori
     FROM products p
     LEFT JOIN categories c ON p.id_kategori = c.id_kategori
     WHERE p.stok <= 10
     ORDER BY p.stok ASC
     LIMIT 5"
)->fetchAll();

// Produk terbaru
$produkTerbaru = $pdo->query(
    "SELECT p.id_produk, p.nama_produk, p.harga,
            p.stok, c.nama_kategori
     FROM products p
     LEFT JOIN categories c ON p.id_kategori = c.id_kategori
     ORDER BY p.id_produk DESC
     LIMIT 5"
)->fetchAll();

admin_awal("Dashboard", "dashboard");
?>

<div class="page-head">
    <div>
        <h1>Dashboard Admin</h1>
        <p>Ringkasan pengelolaan DistribuMart</p>
    </div>

    <div class="actions">
        <a class="btn btn-primary" href="produk_form.php">
            + Tambah Produk
        </a>
    </div>
</div>

<section class="grid-4">

    <div class="card kpi">
        <div class="kpi-top">
            <span>Total Produk</span>
        </div>
        <div class="kpi-v">
            <?= $totalProduk ?>
        </div>
        <div class="kpi-n">Produk terdaftar</div>
    </div>

    <div class="card kpi">
        <div class="kpi-top">
            <span>Total Kategori</span>
        </div>
        <div class="kpi-v">
            <?= $totalKategori ?>
        </div>
        <div class="kpi-n">Kategori produk</div>
    </div>

    <div class="card kpi">
        <div class="kpi-top">
            <span>Total Pelanggan</span>
        </div>
        <div class="kpi-v">
            <?= $totalPelanggan ?>
        </div>
        <div class="kpi-n">Akun terdaftar</div>
    </div>

    <div class="card kpi">
        <div class="kpi-top">
            <span>Stok Menipis</span>
        </div>
        <div class="kpi-v">
            <?= count($stokTipis) ?>
        </div>
        <div class="kpi-n">Stok 10 atau kurang</div>
    </div>

</section>

<div class="split">

    <section class="card grow">
        <div class="card-h">
            <div>
                <h2>Produk Terbaru</h2>
                <p>Lima produk terakhir yang ditambahkan</p>
            </div>

            <a class="link" href="produk.php">
                Kelola Produk
            </a>
        </div>

        <div class="tbl-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($produkTerbaru as $p): ?>
                    <tr>
                        <td>
                            <b><?= e($p["nama_produk"]) ?></b>
                        </td>

                        <td>
                            <?= e($p["nama_kategori"] ?? "-") ?>
                        </td>

                        <td>
                            Rp <?= number_format((float)$p["harga"], 0, ",", ".") ?>
                        </td>

                        <td>
                            <?= (int)$p["stok"] ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (!$produkTerbaru): ?>
                    <tr>
                        <td colspan="4" style="text-align:center">
                            Belum ada produk.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="card aside">
        <div class="card-h">
            <div>
                <h2>Stok Menipis</h2>
                <p>Produk dengan stok 10 atau kurang</p>
            </div>
        </div>

        <div class="card-b">
            <?php foreach ($stokTipis as $p): ?>
                <div class="list-row">
                    <div>
                        <b><?= e($p["nama_produk"]) ?></b>
                        <span style="display:block;font-size:12px;color:var(--muted)">
                            <?= e($p["nama_kategori"] ?? "-") ?>
                            · Stok: <?= (int)$p["stok"] ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (!$stokTipis): ?>
                <p>Tidak ada stok menipis.</p>
            <?php endif; ?>
        </div>
    </section>

</div>

<?php admin_akhir(); ?>
