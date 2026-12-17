<?php
require_once "controller/book.php";
$book = new Book();
$datas = $book->getAllBooks();

function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Buku - Perpustakaan</title>
  <link rel="stylesheet" href="assets/style.css">
</head>

<body>
  <div class="container">

    <h1>Data Buku Perpustakaan</h1>
    <p class="subtitle">Kelola koleksi buku: tambah buku baru, perbarui stok atau edisi, atau hapus buku yang sudah tidak dipakai.</p>

    <a href="crud/form.php" class="tambah">+ Tambah Buku</a>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th class="tengah">No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Edisi</th>
            <th class="tengah">Stok</th>
            <th class="tengah">Aksi</th>
          </tr>
        </thead>

        <tbody>
          <?php if (count($datas) === 0): ?>
            <tr><td colspan="7" class="kosong">Belum ada buku. Klik "Tambah Buku" untuk menambahkan.</td></tr>
          <?php endif; ?>

          <?php $i = 1; foreach ($datas as $data): ?>
            <tr>
              <td class="tengah"><?= $i++ ?></td>
              <td><?= e($data['title']) ?></td>
              <td><?= e($data['author']) ?></td>
              <td><?= e($data['publisher']) ?></td>
              <td><?= e($data['edition']) ?></td>
              <td class="tengah <?= $data['stock'] == 0 ? 'stok-habis' : '' ?>"><?= (int) $data['stock'] ?></td>
              <td class="aksi tengah">
                <!-- Edit: kirim id buku lewat URL ke form.php -->
                <a href="crud/form.php?id=<?= (int) $data['id'] ?>">
                  <button type="button" class="edit">Edit</button>
                </a>

                <!-- Hapus: kirim id lewat POST ke delete.php, dengan konfirmasi -->
                <form action="crud/delete.php" method="post" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                  <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
                  <button type="submit" class="hapus">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div>
</body>

</html>
