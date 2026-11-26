<?php
require_once 'Kucing.php';
require_once 'Anjing.php';
$kucing = new Kucing("Jaja", 3);
$anjing = new Anjing("Edi", 5);

$daftarHewan = [$kucing, $anjing];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Hewan</title>
</head>
<body>
    <h1>Data Hewan</h1>
    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Umur</th>
            <th>Jenis</th>
            <th>Suara</th>
        </tr>
        <?php foreach ($daftarHewan as $h): ?>
        <tr>
            <td><?= $h->getNama() ?></td>
            <td><?= $h->getUmur() ?> tahun</td>
            <td><?= $h->getJenis() ?></td>
            <td><?= $h->getSuara() ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>