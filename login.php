<?php
require_once "koneksi.php";
require_once "helper.php";

// Jika sudah login, langsung arahkan sesuai peran
if (isset($_SESSION["user_id"])) {
    header("Location: " . ($_SESSION["role"] === "admin" ? "admin/index.php" : "dashboard.php"));
    exit;
}

$error = "";
$flash = ambil_flash();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $error = "Email dan password wajib diisi!";

    } else {

        // Login bisa memakai email ATAU nomor handphone
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR whatsapp = ? LIMIT 1");
        $stmt->execute([$email, $email]);
        $user = $stmt->fetch();

        
if ($user && password_verify($password, $user["password"])) {

    // Regenerasi session untuk keamanan
    session_regenerate_id(true);

    // Simpan data pengguna ke session
    $_SESSION["user_id"]       = $user["id_user"];
    $_SESSION["nama_pengguna"] = $user["nama_pemilik"];
    $_SESSION["nama_toko"]     = $user["nama_toko"];
    $_SESSION["email"]         = $user["email"];
    $_SESSION["whatsapp"]      = $user["whatsapp"];
    $_SESSION["role"]          = $user["role"];

    // Arahkan pengguna berdasarkan role
    header("Location: " . (
        $user["role"] === "admin"
        ? "admin/index.php"
        : "dashboard.php"
    ));
    exit;

} else {

    $error = "Email/No. HP atau password salah!";

}
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DistribuMart</title>
    <link rel="stylesheet" href="login.css">
    <style>.pesan-error{background:#fdecea;color:#b3261e;padding:10px 14px;border-radius:8px;margin-bottom:14px;font-weight:600}.pesan-ok{background:#e3f5f1;color:#0e8570;padding:10px 14px;border-radius:8px;margin-bottom:14px;font-weight:600}</style>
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
            <a href="register.php" class="btn btn-primary">Daftar</a>
        </div>
    </nav>

    <!-- LOGIN FORM -->
    <main class="auth-container">

        <!-- HEADER LOGIN -->
        <div class="auth-header">
            <h2>Selamat Datang Kembali</h2>
            <p class="auth-description">
                Masuk untuk melanjutkan belanja grosir toko Anda
            </p>
        </div>

        <!-- FORM LOGIN -->
        <?php if (!empty($error)) : ?>
            <p class="pesan-error"><?= e($error) ?></p>
        <?php endif; ?>
        <?php if ($flash) : ?>
            <p class="pesan-ok"><?= e($flash["pesan"]) ?></p>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <!-- EMAIL / NOMOR HANDPHONE -->
            <div class="form-group">
                <label for="email">Alamat Email atau No. Handphone</label>
                <input
                    type="text"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="contoh: budi@warungberkah.com"
                    required
                >
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password Anda"
                    required
                >
            </div>

            <!-- TOMBOL LOGIN -->
            <button type="submit" class="btn btn-primary login-button">
                Masuk ke Akun Toko →
            </button>
        </form>

        <!-- LINK REGISTER -->
        <p class="register-link">
            Belum punya akun mitra?
            <a href="register.php">Daftar sekarang</a>
        </p>

    </main>

</body>
</html>
