
<?php
require_once __DIR__ . "/_auth.php";

// Hanya menerima permintaan POST dengan token CSRF valid
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid()) {
    http_response_code(400);
    die("Permintaan tidak valid.");
}

// Ambil ID produk
$id = (int) ($_POST["id"] ?? 0);

if ($id <= 0) {
    set_flash("err", "ID produk tidak valid.");
    header("Location: produk.php");
    exit;
}

// Hapus produk menggunakan tabel dan kolom yang benar
$stmt = $pdo->prepare("
    DELETE FROM products
    WHERE id_produk = ?
");

$stmt->execute([$id]);

if ($stmt->rowCount() > 0) {
    set_flash("ok", "Produk berhasil dihapus.");
} else {
    set_flash("err", "Produk tidak ditemukan.");
}

header("Location: produk.php");
exit;
