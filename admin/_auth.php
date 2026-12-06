<?php
// Dipanggil di baris pertama SETIAP halaman admin.
// Hanya pengguna yang sudah login DAN berperan admin yang boleh masuk.
require_once __DIR__ . "/../koneksi.php";
require_once __DIR__ . "/../helper.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

if (($_SESSION["role"] ?? "") !== "admin") {
    http_response_code(403);
    die("Akses ditolak. Halaman ini khusus admin.");
}
