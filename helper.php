<?php
// Fungsi bantu yang dipakai bersama oleh semua halaman.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Escape output agar aman dari XSS
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}

// Format rupiah: 68500 -> Rp 68.500
function rupiah($angka): string
{
    return "Rp " . number_format((int) $angka, 0, ",", ".");
}

// Pesan sekali tampil (flash message)
function set_flash(string $tipe, string $pesan): void
{
    $_SESSION["flash"] = ["tipe" => $tipe, "pesan" => $pesan];
}

function ambil_flash(): ?array
{
    $f = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $f;
}

// Token CSRF untuk form yang mengubah data
function csrf_token(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_valid(): bool
{
    return isset($_POST["csrf"], $_SESSION["csrf"])
        && hash_equals($_SESSION["csrf"], $_POST["csrf"]);
}
