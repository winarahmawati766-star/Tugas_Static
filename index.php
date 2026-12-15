
<?php

require_once "Buku.php";

$buku1 = new Buku("OOP PHP", 2024, "Andi");
$buku2 = new Buku("Belajar PHP", 2025, "Budi");

$buku1->pinjamBuku();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Perpustakaan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .nama {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        h3 {
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .angka {
            font-size: 28px;
            font-weight: bold;
        }

        .status {
            font-weight: bold;
        }

        .dipinjam {
            color: #c47a16;
        }

        .tersedia {
            color: #21864a;
        }

        .kesimpulan {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>SISTEM PERPUSTAKAAN</h2>

    <div class="nama">
        <?= Buku::$namaPerpustakaan ?>
    </div>

    <h3>1. Validasi Judul</h3>

    <table>
        <tr>
            <td>Judul benar</td>
            <td><?= var_export(Buku::judulValid("OOP PHP"), true) ?></td>
        </tr>

        <tr>
            <td>Judul kosong</td>
            <td><?= var_export(Buku::judulValid(" "), true) ?></td>
        </tr>
    </table>

    <h3>2. Jumlah Objek Buku</h3>

    <div class="angka">
        <?= Buku::getJumlahDibuat() ?>
    </div>

    <p>Hasil dari Buku::getJumlahDibuat()</p>

    <h3>3. Akses Static Property</h3>

    <p>
        Buku::$jumlahDibuat =
        <strong><?= Buku::$jumlahDibuat ?></strong>
    </p>

    <h3>4. State Instance dan Status Peminjaman</h3>

    <table>
        <tr>
            <td colspan="2"><strong>Buku Pertama</strong></td>
        </tr>
        <tr>
            <td>Judul</td>
            <td><?= $buku1->judul ?></td>
        </tr>
        <tr>
            <td>Tahun Terbit</td>
            <td><?= $buku1->tahunTerbit ?></td>
        </tr>
        <tr>
            <td>Penulis</td>
            <td><?= $buku1->penulis ?></td>
        </tr>
        <tr>
            <td>Status</td>
            <td class="status dipinjam">
                <?= $buku1->sedangDipinjam ? "Dipinjam" : "Tersedia" ?>
            </td>
        </tr>

        <tr>
            <td colspan="2"><strong>Buku Kedua</strong></td>
        </tr>
        <tr>
            <td>Judul</td>
            <td><?= $buku2->judul ?></td>
        </tr>
        <tr>
            <td>Tahun Terbit</td>
            <td><?= $buku2->tahunTerbit ?></td>
        </tr>
        <tr>
            <td>Penulis</td>
            <td><?= $buku2->penulis ?></td>
        </tr>
        <tr>
            <td>Status</td>
            <td class="status tersedia">
                <?= $buku2->sedangDipinjam ? "Dipinjam" : "Tersedia" ?>
            </td>
        </tr>
    </table>

    <div class="kesimpulan">
        <strong>Kesimpulan Pengujian</strong>
        <p>
            Seluruh skenario pengujian berhasil.
            Jumlah objek tercatat sebanyak 2 dan status
            peminjaman setiap objek tetap terpisah.
        </p>
    </div>

</div>

</body>
</html>
