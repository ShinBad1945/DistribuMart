
<?php
require_once __DIR__ . "/_auth.php";
require_once __DIR__ . "/_layout.php";

const FOLDER_GAMBAR = __DIR__ . "/../uploads/products/";
const URL_GAMBAR = "uploads/products/";

// Ambil kategori dari database
$stmtKategori = $pdo->query("
    SELECT id_kategori, nama_kategori
    FROM categories
    ORDER BY nama_kategori ASC
");

$daftarKategori = $stmtKategori->fetchAll(PDO::FETCH_ASSOC);

$idKategoriValid = array_map(
    "intval",
    array_column($daftarKategori, "id_kategori")
);

// Identifikasi tambah atau edit
$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);
$edit = $id > 0;

// Nilai awal form
$data = [
    "id_kategori" => $idKategoriValid[0] ?? 0,
    "nama_produk" => "",
    "deskripsi" => "",
    "harga" => "",
    "stok" => "0",
    "gambar" => null
];

// Ambil produk jika mode edit
if ($edit) {
    $stmt = $pdo->prepare("
        SELECT * FROM products
        WHERE id_produk = ?
    ");

    $stmt->execute([$id]);
    $produk = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$produk) {
        set_flash("err", "Produk tidak ditemukan.");
        header("Location: produk.php");
        exit;
    }

    $data = $produk;
}

$gambarLama = $data["gambar"];
$errors = [];

// Proses ketika tombol simpan ditekan
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!csrf_valid()) {
        die("Token CSRF tidak valid. Silakan muat ulang halaman.");
    }

    $data["nama_produk"] = trim($_POST["nama_produk"] ?? "");
    $data["id_kategori"] = (int) ($_POST["id_kategori"] ?? 0);
    $data["deskripsi"] = trim($_POST["deskripsi"] ?? "");
    $data["harga"] = trim($_POST["harga"] ?? "");
    $data["stok"] = trim($_POST["stok"] ?? "");

    // Validasi nama
    if (
        $data["nama_produk"] === "" ||
        mb_strlen($data["nama_produk"]) > 150
    ) {
        $errors["nama_produk"] = "Nama produk wajib diisi, maksimal 150 karakter.";
    }

    // Validasi kategori
    if (!in_array($data["id_kategori"], $idKategoriValid, true)) {
        $errors["id_kategori"] = "Pilih kategori yang tersedia.";
    }

    // Validasi harga
    if (
        !preg_match('/^\d{1,10}$/', $data["harga"]) ||
        (int) $data["harga"] <= 0
    ) {
        $errors["harga"] = "Harga harus berupa angka lebih dari 0.";
    }

    // Validasi stok
    if (!preg_match('/^\d{1,9}$/', $data["stok"])) {
        $errors["stok"] = "Stok harus berupa angka 0 atau lebih.";
    }

    // Persiapkan upload gambar
    $gambarBaru = null;
    $fileGambar = $_FILES["gambar"] ?? null;

    if ($fileGambar && $fileGambar["error"] !== UPLOAD_ERR_NO_FILE) {

        if ($fileGambar["error"] !== UPLOAD_ERR_OK) {
            $errors["gambar"] = "Gagal mengunggah gambar.";

        } elseif ($fileGambar["size"] > 2 * 1024 * 1024) {
            $errors["gambar"] = "Ukuran gambar maksimal 2 MB.";

        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $tipe = $finfo->file($fileGambar["tmp_name"]);

            $format = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            $ekstensi = $format[$tipe] ?? null;

            if (!$ekstensi) {
                $errors["gambar"] = "Format gambar harus JPG, PNG, atau WEBP.";
            } else {
                $gambarBaru = "produk_" . bin2hex(random_bytes(8)) . "." . $ekstensi;
            }
        }
    }

    // Simpan gambar jika upload valid
    $gambarSimpan = $gambarLama;

    if (!$errors && $gambarBaru !== null) {

        if (!is_dir(FOLDER_GAMBAR)) {
            if (!mkdir(FOLDER_GAMBAR, 0755, true) && !is_dir(FOLDER_GAMBAR)) {
                $errors["gambar"] = "Folder penyimpanan gambar tidak dapat dibuat.";
            }
        }

        if (
            !$errors &&
            move_uploaded_file(
                $fileGambar["tmp_name"],
                FOLDER_GAMBAR . $gambarBaru
            )
        ) {
            $gambarSimpan = URL_GAMBAR . $gambarBaru;
        } elseif (!$errors) {
            $errors["gambar"] = "Gambar tidak dapat disimpan di server.";
        }
    }

    // Simpan ke database
    if (!$errors) {

        try {
            $nilai = [
                $data["id_kategori"],
                $data["nama_produk"],
                $data["deskripsi"] !== "" ? $data["deskripsi"] : null,
                (int) $data["harga"],
                (int) $data["stok"],
                $gambarSimpan
            ];

            if ($edit) {

                $sql = "
                    UPDATE products
                    SET id_kategori = ?,
                        nama_produk = ?,
                        deskripsi = ?,
                        harga = ?,
                        stok = ?,
                        gambar = ?
                    WHERE id_produk = ?
                ";

                $nilai[] = $id;

                $stmt = $pdo->prepare($sql);
                $stmt->execute($nilai);

                set_flash("ok", "Produk berhasil diperbarui.");

            } else {

                $sql = "
                    INSERT INTO products
                    (id_kategori, nama_produk, deskripsi, harga, stok, gambar)
                    VALUES (?, ?, ?, ?, ?, ?)
                ";

                $stmt = $pdo->prepare($sql);
                $stmt->execute($nilai);

                set_flash("ok", "Produk baru berhasil ditambahkan.");
            }

            // Hapus gambar lama setelah database berhasil diperbarui
            if (
                $gambarBaru !== null &&
                $gambarLama &&
                str_starts_with($gambarLama, URL_GAMBAR)
            ) {
                $fileLama = FOLDER_GAMBAR . basename($gambarLama);

                if (is_file($fileLama)) {
                    unlink($fileLama);
                }
            }

            header("Location: produk.php");
            exit;

        } catch (PDOException $e) {
            // Hapus gambar baru jika proses database gagal
            if ($gambarBaru !== null) {
                $fileBaru = FOLDER_GAMBAR . $gambarBaru;

                if (is_file($fileBaru)) {
                    unlink($fileBaru);
                }
            }

            $errors["database"] = "Gagal menyimpan produk: " . $e->getMessage();
        }
    }
}

$judul = $edit ? "Edit Produk" : "Tambah Produk";

admin_awal($judul, "produk");
?>

<div>
    <div class="crumb">
        <a href="produk.php">Katalog Produk</a>
        <span>/</span>
        <span><?= e($judul) ?></span>
    </div>

    <div class="page-head">
        <div>
            <h1><?= e($judul) ?></h1>
            <p>Lengkapi data produk agar tampil di katalog pelanggan.</p>
        </div>
    </div>
</div>

<?php if (isset($errors["database"])) : ?>
    <div class="err-text">
        <?= e($errors["database"]) ?>
    </div>
<?php endif; ?>

<form class="card"
      method="POST"
      action="produk_form.php<?= $edit ? "?id=" . $id : "" ?>"
      enctype="multipart/form-data"
      novalidate>

    <?= csrf_field() ?>

    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="card-b form-grid">

        <div class="field" style="grid-column:1/-1">
            <label for="nama_produk">Nama Produk</label>

            <input class="input"
                   id="nama_produk"
                   name="nama_produk"
                   value="<?= e($data["nama_produk"]) ?>"
                   placeholder="Misal: Beras Premium 5 kg">

            <?php if (isset($errors["nama_produk"])) : ?>
                <span class="err-text"><?= e($errors["nama_produk"]) ?></span>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="id_kategori">Kategori Produk</label>

            <select class="select" id="id_kategori" name="id_kategori">
                <option value="">-- Pilih Kategori --</option>

                <?php foreach ($daftarKategori as $k) : ?>
                    <option value="<?= (int) $k["id_kategori"] ?>"
                        <?= (int) $data["id_kategori"] === (int) $k["id_kategori"] ? "selected" : "" ?>>
                        <?= e($k["nama_kategori"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <?php if (isset($errors["id_kategori"])) : ?>
                <span class="err-text"><?= e($errors["id_kategori"]) ?></span>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="harga">Harga (Rp)</label>

            <div class="input-ad">
                <span class="pre">Rp</span>

                <input class="input"
                       id="harga"
                       name="harga"
                       inputmode="numeric"
                       value="<?= e($data["harga"]) ?>"
                       placeholder="68500">
            </div>

            <?php if (isset($errors["harga"])) : ?>
                <span class="err-text"><?= e($errors["harga"]) ?></span>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="stok">Jumlah Stok</label>

            <input class="input"
                   id="stok"
                   name="stok"
                   inputmode="numeric"
                   value="<?= e($data["stok"]) ?>">

            <?php if (isset($errors["stok"])) : ?>
                <span class="err-text"><?= e($errors["stok"]) ?></span>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="gambar">Gambar Produk (Opsional)</label>

            <input class="input"
                   type="file"
                   id="gambar"
                   name="gambar"
                   accept="image/jpeg,image/png,image/webp">

            <span class="hint">
                JPG, PNG, atau WEBP, maksimal 2 MB.
                <?= $gambarLama ? "Kosongkan jika tidak ingin mengganti gambar." : "" ?>
            </span>

            <?php if ($gambarLama) : ?>
                <img src="../<?= e($gambarLama) ?>"
                     alt="Gambar produk saat ini"
                     style="width:72px;height:72px;object-fit:cover;border-radius:10px;border:1px solid var(--line)">
            <?php endif; ?>

            <?php if (isset($errors["gambar"])) : ?>
                <span class="err-text"><?= e($errors["gambar"]) ?></span>
            <?php endif; ?>
        </div>

        <div class="field" style="grid-column:1/-1">
            <label for="deskripsi">Deskripsi</label>

            <textarea class="textarea"
                      id="deskripsi"
                      name="deskripsi"
                      rows="3"
                      placeholder="Keterangan singkat produk"><?= e($data["deskripsi"] ?? "") ?></textarea>
        </div>

    </div>

    <div class="card-b form-actions" style="border-top:1px solid var(--line)">
        <button class="btn btn-primary" type="submit">
            <?= $edit ? "Simpan Perubahan" : "Simpan Produk" ?>
        </button>

        <a class="btn" href="produk.php">Batal</a>
    </div>

</form>

<?php admin_akhir(); ?>
