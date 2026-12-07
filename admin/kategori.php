
<?php
require_once __DIR__ . "/_auth.php";
require_once __DIR__ . "/_layout.php";

// Mengambil kata pencarian
$q = trim($_GET["q"] ?? "");

// Query menampilkan kategori
$sql = "SELECT id_kategori, nama_kategori, deskripsi
        FROM categories";

$params = [];

if ($q !== "") {
    $sql .= " WHERE nama_kategori LIKE ?";
    $params[] = "%$q%";
}

$sql .= " ORDER BY id_kategori DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$kategori = $stmt->fetchAll();

// Menghitung jumlah kategori
$totalKategori = count($kategori);

admin_awal("Kategori Produk", "kategori");
?>

<div class="page-head">
    <div>
        <h1>Kategori Produk</h1>
        <p>Kelola kategori produk DistribuMart.</p>
    </div>

    <div class="actions">
        <a class="btn btn-primary"
           href="kategori_form.php">
            + Tambah Kategori
        </a>

        <a class="btn" href="kategori_pdf.php">
            Cetak PDF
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
                placeholder="Cari nama kategori..."
                value="<?= e($q) ?>"
            >
        </div>

        <button class="btn" type="submit">Cari</button>

        <a class="btn" href="kategori.php">Reset</a>
    </form>

    <div class="card-b">
        <p>
            Total kategori ditemukan:
            <b><?= $totalKategori ?></b>
        </p>
    </div>

    <div class="tbl-wrap">
        <table class="tbl">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php if ($kategori): ?>
                <?php foreach ($kategori as $k): ?>
                <tr>
                    <td><?= (int)$k["id_kategori"] ?></td>

                    <td>
                        <b><?= e($k["nama_kategori"]) ?></b>
                    </td>

                    <td><?= e($k["deskripsi"] ?? "-") ?></td>

                    <td>
                        <div class="row-actions">
                            <a class="btn btn-sm"
                               href="kategori_form.php?id=<?= (int)$k["id_kategori"] ?>">
                                Edit
                            </a>

                            <form
                                class="inline"
                                method="POST"
                                action="kategori_hapus.php"
                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                            >
                                <?= csrf_field() ?>

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$k["id_kategori"] ?>"
                                >

                                <button class="btn btn-sm"
                                        type="submit">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>

            <?php else: ?>
                <tr>
                    <td colspan="4">
                        Data kategori tidak ditemukan.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php admin_akhir(); ?>
