<?php
require_once "koneksi.php";
require_once "helper.php";

$error = "";
$namaPemilik = $namaToko = $email = $whatsapp = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $namaPemilik = trim($_POST["owner_name"] ?? "");
    $namaToko    = trim($_POST["store_name"] ?? "");
    $email       = trim($_POST["reg_email"] ?? "");
    $whatsapp    = trim($_POST["whatsapp"] ?? "");
    $password    = $_POST["reg_password"] ?? "";
    $konfirmasi  = $_POST["confirm_password"] ?? "";

    if ($namaPemilik === "" || $namaToko === "" || $email === "" ||
        $whatsapp === "" || $password === "" || $konfirmasi === "") {

        $error = "Semua field wajib diisi!";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Format email tidak valid!";

    } elseif (!preg_match('/^[0-9+]{9,16}$/', $whatsapp)) {

        $error = "Nomor WhatsApp hanya boleh angka (9-16 digit)!";

    } elseif ($password !== $konfirmasi) {

        $error = "Password dan konfirmasi password tidak sama!";

    } elseif (strlen($password) < 8) {

        $error = "Password minimal 8 karakter!";

    } else {

        // Cek apakah email atau WhatsApp sudah terdaftar
        
// Cek apakah email atau WhatsApp sudah terdaftar
$cek = $pdo->prepare(
    "SELECT id_user FROM users WHERE email = ? OR whatsapp = ?"
);

$cek->execute([$email, $whatsapp]);

if ($cek->fetch()) {

    $error = "Email atau nomor WhatsApp sudah terdaftar!";

} else {

    // Enkripsi password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Simpan data pengguna
    $simpan = $pdo->prepare(
        "INSERT INTO users
        (nama_pemilik, nama_toko, email, whatsapp, password, role)
        VALUES (?, ?, ?, ?, ?, 'pelanggan')"
    );

    $simpan->execute([
        $namaPemilik,
        $namaToko,
        $email,
        $whatsapp,
        $hash
    ]);

    set_flash("ok", "Registrasi berhasil! Silakan masuk dengan akun Anda.");

    header("Location: login.php");
    exit;
}
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - DistribuMart</title>
    <link rel="stylesheet" href="register.css">
    <style>.pesan-error{background:#fdecea;color:#b3261e;padding:10px 14px;border-radius:8px;margin-bottom:14px;font-weight:600}</style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">
            <img src="Bahan/Logo_Distribumart.png" alt="Logo DistribuMart">
            <div class="logo-text">
                <span>Distribu<span class="mart">Mart</span></span>
                <small>Harga Grosir</small>
            </div>
        </div>

        <div class="auth-buttons">
            <a href="login.php" class="btn btn-outline">Masuk</a>
        </div>
    </nav>

    <!-- REGISTER FORM -->
    <main class="auth-container register-container">

        <!-- HEADER REGISTER -->
        <div class="auth-header">
            <h2>Buat Akun DistribuMart</h2>
            <p class="register-description">
                Pendaftaran 100% gratis & dapatkan akses ke harga distributor
            </p>
        </div>

        <!-- FORM REGISTER -->
        <form action="register.php" method="POST">
            <?php if (!empty($error)) : ?>
            <p class="pesan-error"><?= e($error) ?></p>
            <?php endif; ?>

            <!-- NAMA PEMILIK & NAMA TOKO -->
            <div class="register-form-grid">
                <div class="form-group">
                    <label for="owner_name">Nama Lengkap Pemilik *</label>
                    <input
                        type="text"
                        id="owner_name"
                        name="owner_name"
                        value="<?= e($namaPemilik) ?>"
                        class="form-control"
                        placeholder="contoh: Budi Santoso"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="store_name">Nama Toko / Warung *</label>
                    <input
                        type="text"
                        id="store_name"
                        name="store_name"
                        value="<?= e($namaToko) ?>"
                        class="form-control"
                        placeholder="contoh: Toko Berkah Jaya"
                        required
                    >
                </div>
            </div>

            <!-- EMAIL & WHATSAPP -->
            <div class="register-form-grid">
                <div class="form-group">
                    <label for="reg_email">Alamat Email *</label>
                    <input
                        type="email"
                        id="reg_email"
                        name="reg_email"
                        value="<?= e($email) ?>"
                        class="form-control"
                        placeholder="budi@warungberkah.com"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="whatsapp">Nomor WhatsApp *</label>
                    <input
                        type="tel"
                        id="whatsapp"
                        name="whatsapp"
                        value="<?= e($whatsapp) ?>"
                        class="form-control"
                        placeholder="08123456789"
                        required
                    >
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="register-form-grid">
                <div class="form-group">
                    <label for="reg_password">Password *</label>
                    <input
                        type="password"
                        id="reg_password"
                        name="reg_password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password *</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        class="form-control"
                        placeholder="Ulangi password"
                        required
                    >
                </div>
            </div>

            <!-- TOMBOL REGISTER -->
            <button type="submit" class="btn btn-primary register-button">
                Daftar Sekarang - Gratis →
            </button>
        </form>

        <!-- LINK LOGIN -->
        <p class="login-link">
            Sudah punya akun warung?
            <a href="login.php">Masuk di sini</a>
        </p>

    </main>

</body>
</html>
