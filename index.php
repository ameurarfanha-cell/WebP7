<?php
require_once "Buku.php";

$buku = new Buku();
$data = $buku->tampilData();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Buku Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Data Buku Perpustakaan</h1>
        <p class="sub">Studi kasus: Basis Data Perpustakaan (OOP PHP)</p>
        <div class="tabel-wrap">
            <table>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                </tr>
                <?php $no = 1; foreach ($data as $b) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($b['kode_buku']) ?></td>
                    <td><?= htmlspecialchars($b['judul']) ?></td>
                    <td><?= htmlspecialchars($b['pengarang']) ?></td>
                    <td><?= htmlspecialchars($b['kategori']) ?></td>
                    <td><?= $b['tahun'] ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>