<?php
require_once __DIR__ . "/../controller/book.php";

$book = new Book();

// Ada ?id= di URL berarti mode edit, jika tidak berarti mode tambah
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;
$film = null; // data buku yang sedang diedit
$error = "";

if ($isEdit) {
    $film = $book->getBookById($id);
    if ($film === null) {
        echo "<script>alert('Buku tidak ditemukan'); window.location.href='../index.php';</script>";
        exit;
    }
}

// Proses form (tambah dan update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title'     => trim($_POST['title'] ?? ''),
        'author'    => trim($_POST['author'] ?? ''),
        'publisher' => trim($_POST['publisher'] ?? ''),
        'edition'   => trim($_POST['edition'] ?? ''),
        'stock'     => $_POST['stock'] ?? '',
    ];

    if ($data['title'] === '' || $data['author'] === '' || $data['publisher'] === '' || $data['edition'] === '') {
        $error = "Semua kolom wajib diisi.";
    } elseif (filter_var($data['stock'], FILTER_VALIDATE_INT) === false || (int) $data['stock'] < 0) {
        $error = "Stok harus berupa angka 0 atau lebih.";
    } else {
        $data['stock'] = (int) $data['stock'];

        if ($isEdit) {
            $ok = $book->updateBook($id, $data);
            $pesan = 'Data buku berhasil diperbarui';
        } else {
            $ok = $book->addBook($data);
            $pesan = 'Data buku berhasil disimpan';
        }

        if ($ok) {
            echo "<script>alert('$pesan'); window.location.href='../index.php';</script>";
            exit;
        }
        $error = "Data gagal disimpan.";
    }

    // Jika ada error, tampilkan kembali isian terakhir pengguna
    $film = $data;
}

function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?> - Perpustakaan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
    <div class="container form">

        <h1><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?></h1>
        <p class="subtitle">
            <?= $isEdit
                ? 'Perbarui informasi buku, misalnya edisi atau jumlah stok.'
                : 'Masukkan informasi buku baru untuk ditambahkan ke koleksi.' ?>
        </p>

        <?php if ($error): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="title">Judul Buku</label>
                <input type="text" id="title" name="title" value="<?= e($film['title'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="author">Penulis</label>
                <input type="text" id="author" name="author" value="<?= e($film['author'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="publisher">Penerbit</label>
                <input type="text" id="publisher" name="publisher" value="<?= e($film['publisher'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="edition">Edisi</label>
                <input type="text" id="edition" name="edition" placeholder="Contoh: Edisi 2" value="<?= e($film['edition'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="stock">Stok</label>
                <input type="number" id="stock" name="stock" min="0" value="<?= e($film['stock'] ?? 0) ?>" required>
            </div>

            <div class="button-group">
                <button type="submit" class="simpan"><?= $isEdit ? 'Update Buku' : 'Simpan Buku' ?></button>
                <a href="../index.php" class="kembali">Kembali</a>
            </div>
        </form>

    </div>
</body>

</html>
