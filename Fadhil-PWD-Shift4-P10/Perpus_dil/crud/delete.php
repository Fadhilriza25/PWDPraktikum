<?php
require_once __DIR__ . "/../controller/book.php";

$book = new Book();

// Hanya menerima permintaan POST yang membawa id
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $book->deleteBook((int) $_POST['id']);
    echo "<script>alert('Data buku berhasil dihapus'); window.location.href='../index.php';</script>";
} else {
    echo "<script>alert('ID buku tidak ditemukan'); window.location.href='../index.php';</script>";
}
