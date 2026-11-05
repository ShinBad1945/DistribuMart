
<?php
session_start();

// Memeriksa session login
if (!isset($_SESSION["nama_pengguna"])) {
    header("Location: login.php");
    exit;
}

// Mengambil data pengguna
$namaPengguna = $_SESSION["nama_pengguna"];
$namaToko = $_SESSION["nama_toko"] ?? "Member DistribuMart";

// Menyiapkan variabel
$errors = [];
$hasil = null;

$namaProduk = "";
$jumlahInput = "";
$hargaInput = "";

$jumlah = 0;
$harga = 0;

// FUNCTION MENGHITUNG TOTAL HARGA
function hitungTotal($jumlah, $harga) {
    $total = $jumlah * $harga;

    if ($total > 100000) {
        $diskon = $total * 0.10;
    } else {
        $diskon = 0;
    }

    $totalBayar = $total - $diskon;

    return [
        "total" => $total,
        "diskon" => $diskon,
        "totalBayar" => $totalBayar
    ];
}

// PROSES FORM PEMESANAN
if (
    $_SERVER["REQUEST_METHOD"] == "POST" &&
    ($_POST["aksi"] ?? "") == "hitung_pesanan"
) {
    $namaProduk = trim($_POST["nama_produk"] ?? "");
    $jumlahInput = trim($_POST["jumlah"] ?? "");
    $hargaInput = trim($_POST["harga"] ?? "");

    // VALIDASI NAMA PRODUK
    if (empty($namaProduk)) {
        $errors[] = "Nama produk wajib diisi.";
    }

    // VALIDASI JUMLAH
    if ($jumlahInput === "") {
        $errors[] = "Jumlah barang wajib diisi.";
    } elseif (
        filter_var($jumlahInput, FILTER_VALIDATE_INT) === false ||
        (int)$jumlahInput <= 0
    ) {
        $errors[] = "Jumlah harus lebih dari nol.";
    }

    // VALIDASI HARGA
    if ($hargaInput === "") {
        $errors[] = "Harga barang wajib diisi.";
    } elseif (
        !is_numeric($hargaInput) ||
        !is_finite((float)$hargaInput) ||
        (float)$hargaInput <= 0
    ) {
        $errors[] = "Harga harus lebih dari nol.";
    }

    // JIKA SEMUA DATA VALID
    if (empty($errors)) {
        $jumlah = (int)$jumlahInput;
        $harga = (float)$hargaInput;

        // Memanggil function
        $hasil = hitungTotal($jumlah, $harga);
    }
}
?>
