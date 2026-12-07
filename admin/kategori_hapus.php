
<?php
require_once __DIR__ . "/_auth.php";

// Validasi metode POST dan CSRF
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid()) {
    http_response_code(400);
    die("Permintaan tidak valid.");
}

// Mengambil ID kategori
$id = (int)($_POST["id"] ?? 0);

if ($id <= 0) {
    set_flash("err", "ID kategori tidak valid.");
    header("Location: kategori.php");
    exit;
}

// Memeriksa apakah kategori digunakan produk
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM products
    WHERE id_kategori = ?
");

$stmt->execute([$id]);

if ((int)$stmt->fetchColumn() > 0) {
    set_flash(
        "err",
        "Kategori tidak dapat dihapus karena masih digunakan produk."
    );

    header("Location: kategori.php");
    exit;
}

// Menghapus kategori
$stmt = $pdo->prepare("
    DELETE FROM categories
    WHERE id_kategori = ?
");

$stmt->execute([$id]);

if ($stmt->rowCount() > 0) {
    set_flash("ok", "Kategori berhasil dihapus.");
} else {
    set_flash("err", "Kategori tidak ditemukan.");
}

header("Location: kategori.php");
exit;
