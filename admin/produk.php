
<?php
require_once __DIR__ . "/_auth.php";
require_once __DIR__ . "/_layout.php";

// Pencarian produk
$q = trim($_GET["q"] ?? "");

// Menghitung total produk
$sqlCount = "SELECT COUNT(*) FROM products p";
$params = [];

if ($q !== "") {
    $sqlCount .= " WHERE p.nama_produk LIKE ?";
    $params[] = "%$q%";
}

$stmtCount = $pdo->prepare($sqlCount);
$stmtCount->execute($params);
$totalProduk = (int) $stmtCount->fetchColumn();

// Mengambil data produk dan kategori
$sql = "SELECT
            p.id_produk,
            p.nama_produk,
            p.deskripsi,
            p.harga,
            p.stok,
            p.gambar,
            c.nama_kategori
        FROM products p
        LEFT JOIN categories c
            ON p.id_kategori = c.id_kategori";

if ($q !== "") {
    $sql .= " WHERE p.nama_produk LIKE ?";
}

$sql .= " ORDER BY p.id_produk DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produk = $stmt->fetchAll();

admin_awal("Katalog Produk", "produk");
?>

<div class="page-head">
    <div>
        <h1>Katalog Produk</h1>
        <p>Kelola produk grosir DistribuMart.</p>
    </div>

    <div class="actions">
        <a class="btn btn-primary" href="produk_form.php">
            + Tambah Produk
        </a>
    </div>
</div>

<section class="card">

    <form class="toolbar" method="GET">
        <div class="search">
            <input
                class="input"
                type="search"
                name="q"
                placeholder="Cari nama produk..."
                value="<?= e($q) ?>"
            >
        </div>

        <button class="btn" type="submit">Cari</button>

        <a class="btn" href="produk.php">Reset</a>
    </form>

    <div class="tbl-wrap">
        <table class="tbl">    
<thead>
    <tr>
        <th>ID</th>
        <th>Gambar</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
</thead>
            <tbody>

            <?php foreach ($produk as $p): ?>
                <tr>
                    <td
                    ><?= (int)$p["id_produk"] ?>
                    </td>

<td>
    <?php if (!empty($p["gambar"]) && file_exists(__DIR__ . "/../" . $p["gambar"])): ?>
        <img
            src="../<?= e($p["gambar"]) ?>"
            alt="<?= e($p["nama_produk"]) ?>"
            style="width:55px;height:55px;object-fit:cover;border-radius:8px;"
        >
    <?php else: ?>
        <span>-</span>
    <?php endif; ?>
</td>

                    <td>
                        <b><?= e($p["nama_produk"]) ?></b>
                    </td>

                    <td>
                        <?= e($p["nama_kategori"] ?? "-") ?>
                    </td>

                    <td>
                        <?= rupiah($p["harga"]) ?>
                    </td>

                    <td>
                        <?= (int)$p["stok"] ?>
                    </td>

                    <td>
                        <div class="row-actions">

                            <a
                                class="btn btn-sm"
                                href="produk_form.php?id=<?= (int)$p["id_produk"] ?>"
                            >
                                Edit
                            </a>

                            <form
                                class="inline"
                                method="POST"
                                action="produk_hapus.php"
                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                            >
                                <?= csrf_field() ?>

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$p["id_produk"] ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn btn-sm btn-danger"
                                >
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (!$produk): ?>
                <tr>
                    <td colspan="7" style="text-align:center;padding:25px">
                        Belum ada produk.
                    </td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>

    <div class="card-b">
        Total produk: <b><?= $totalProduk ?></b>
    </div>

</section>

<?php admin_akhir(); ?>
