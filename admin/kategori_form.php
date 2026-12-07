
<?php
require_once __DIR__ . "/_auth.php";
require_once __DIR__ . "/_layout.php";

// Menentukan mode tambah atau edit
$id = (int)($_GET["id"] ?? $_POST["id"] ?? 0);
$edit = $id > 0;

$data = [
    "nama_kategori" => "",
    "deskripsi" => ""
];

$errors = [];

// Mengambil data ketika mode edit
if ($edit) {
    $stmt = $pdo->prepare("
        SELECT * FROM categories
        WHERE id_kategori = ?
    ");
    $stmt->execute([$id]);

    $hasil = $stmt->fetch();

    if (!$hasil) {
        set_flash("err", "Kategori tidak ditemukan.");
        header("Location: kategori.php");
        exit;
    }

    $data = $hasil;
}

// Proses penyimpanan
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!csrf_valid()) {
        die("Token CSRF tidak valid.");
    }

    $data["nama_kategori"] =
        trim($_POST["nama_kategori"] ?? "");

    $data["deskripsi"] =
        trim($_POST["deskripsi"] ?? "");

    // Validasi nama kategori
    if (
        $data["nama_kategori"] === "" ||
        mb_strlen($data["nama_kategori"]) > 100
    ) {
        $errors["nama"] =
            "Nama kategori wajib diisi, maksimal 100 karakter.";
    }

    // Cek nama kategori yang sama
    if (!$errors) {
        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM categories
            WHERE nama_kategori = ?
            AND id_kategori != ?
        ");

        $stmt->execute([
            $data["nama_kategori"],
            $id
        ]);

        if ((int)$stmt->fetchColumn() > 0) {
            $errors["nama"] = "Nama kategori sudah digunakan.";
        }
    }

    // Simpan data
    if (!$errors) {

        if ($edit) {
            $stmt = $pdo->prepare("
                UPDATE categories
                SET nama_kategori = ?,
                    deskripsi = ?
                WHERE id_kategori = ?
            ");

            $stmt->execute([
                $data["nama_kategori"],
                $data["deskripsi"] !== ""
                    ? $data["deskripsi"] : null,
                $id
            ]);

            set_flash("ok", "Kategori berhasil diperbarui.");

        } else {
            $stmt = $pdo->prepare("
                INSERT INTO categories
                (nama_kategori, deskripsi)
                VALUES (?, ?)
            ");

            $stmt->execute([
                $data["nama_kategori"],
                $data["deskripsi"] !== ""
                    ? $data["deskripsi"] : null
            ]);

            set_flash("ok", "Kategori berhasil ditambahkan.");
        }

        header("Location: kategori.php");
        exit;
    }
}

$judul = $edit ? "Edit Kategori" : "Tambah Kategori";

admin_awal($judul, "kategori");
?>

<div class="page-head">
    <div>
        <h1><?= e($judul) ?></h1>
        <p>Lengkapi informasi kategori produk.</p>
    </div>
</div>

<form class="card" method="POST"
      action="kategori_form.php<?= $edit ? "?id=".$id : "" ?>">

    <?= csrf_field() ?>

    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="card-b form-grid">

        <div class="field" style="grid-column:1/-1">
            <label for="nama_kategori">Nama Kategori</label>

            <input
                class="input"
                type="text"
                id="nama_kategori"
                name="nama_kategori"
                maxlength="100"
                required
                value="<?= e($data["nama_kategori"]) ?>"
                placeholder="Contoh: Makanan Ringan"
            >

            <?php if (isset($errors["nama"])): ?>
                <span class="err-text">
                    <?= e($errors["nama"]) ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="field" style="grid-column:1/-1">
            <label for="deskripsi">Deskripsi</label>

            <textarea
                class="input"
                id="deskripsi"
                name="deskripsi"
                rows="4"
                placeholder="Masukkan deskripsi kategori"
            ><?= e($data["deskripsi"]) ?></textarea>
        </div>

        <div class="form-actions"
             style="grid-column:1/-1">

            <button class="btn btn-primary" type="submit">
                Simpan Kategori
            </button>

            <a class="btn" href="kategori.php">
                Batal
            </a>

        </div>

    </div>
</form>

<?php admin_akhir(); ?>
