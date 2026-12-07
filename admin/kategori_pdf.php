
<?php
require_once __DIR__ . "/_auth.php";

// Memanggil library Dompdf
require_once __DIR__ . "/../vendor/autoload.php";

use Dompdf\Dompdf;
use Dompdf\Options;

// Mengambil seluruh data kategori dari database
$stmt = $pdo->query("
    SELECT id_kategori, nama_kategori, deskripsi
    FROM categories
    ORDER BY id_kategori ASC
");

$kategori = $stmt->fetchAll();

// Mengatur tanggal laporan
$tanggal = date("d-m-Y H:i");

// Mengatur konfigurasi Dompdf
$options = new Options();
$options->set("isRemoteEnabled", false);
$options->set("defaultFont", "DejaVu Sans");

$dompdf = new Dompdf($options);

// Membuat isi HTML PDF
$html = '
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">

<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
        color: #333;
    }

    h1 {
        text-align: center;
        color: #244F86;
        margin-bottom: 5px;
    }

    .subtitle {
        text-align: center;
        margin-bottom: 25px;
        color: #666;
    }

    .info {
        margin-bottom: 15px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background-color: #244F86;
        color: white;
        padding: 10px;
        text-align: left;
    }

    td {
        border: 1px solid #ddd;
        padding: 9px;
    }

    tr:nth-child(even) {
        background-color: #f2f5f9;
    }

    .total {
        margin-top: 15px;
        font-weight: bold;
    }

    .footer {
        margin-top: 35px;
        text-align: right;
        font-size: 10px;
        color: #777;
    }
</style>
</head>

<body>

<h1>DISTRIBUMART</h1>

<div class="subtitle">
    Laporan Data Kategori Produk
</div>

<div class="info">
    Tanggal Cetak: ' . htmlspecialchars($tanggal) . '
</div>

<table>
    <thead>
        <tr>
            <th width="10%">No.</th>
            <th width="30%">Nama Kategori</th>
            <th width="60%">Deskripsi</th>
        </tr>
    </thead>

    <tbody>';

// Memasukkan data kategori ke tabel PDF
$no = 1;

foreach ($kategori as $k) {

    $nama = htmlspecialchars(
        $k["nama_kategori"] ?? "",
        ENT_QUOTES,
        "UTF-8"
    );

    $deskripsi = htmlspecialchars(
        $k["deskripsi"] ?? "-",
        ENT_QUOTES,
        "UTF-8"
    );

    $html .= '
        <tr>
            <td>' . $no++ . '</td>
            <td>' . $nama . '</td>
            <td>' . $deskripsi . '</td>
        </tr>';
}

if (count($kategori) === 0) {
    $html .= '
        <tr>
            <td colspan="3" style="text-align:center">
                Belum ada data kategori.
            </td>
        </tr>';
}

$html .= '
    </tbody>
</table>

<div class="total">
    Total Kategori: ' . count($kategori) . '
</div>

<div class="footer">
    Dokumen dibuat secara otomatis oleh sistem DistribuMart.
</div>

</body>
</html>';

// Mengubah HTML menjadi PDF
$dompdf->loadHtml($html);

// Mengatur ukuran kertas
$dompdf->setPaper("A4", "portrait");

// Proses rendering PDF
$dompdf->render();

// Menampilkan dan mengunduh PDF
$dompdf->stream(
    "Laporan-Kategori-DistribuMart.pdf",
    ["Attachment" => true]
);

exit;
