<?php
require_once __DIR__ . "/../model/database.php";

class Book
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    // READ: ambil semua buku
    function getAllBooks()
    {
        return $this->db->select("SELECT * FROM books ORDER BY id DESC");
    }

    // READ: ambil satu buku berdasarkan id (null jika tidak ada)
    function getBookById($id)
    {
        $result = $this->db->select("SELECT * FROM books WHERE id = ?", "i", [$id]);
        return $result[0] ?? null;
    }

    // CREATE: tambah buku baru
    function addBook($data)
    {
        return $this->db->execute(
            "INSERT INTO books (title, author, publisher, edition, stock) VALUES (?, ?, ?, ?, ?)",
            "ssssi",
            [$data['title'], $data['author'], $data['publisher'], $data['edition'], $data['stock']]
        );
    }

    // UPDATE: perbarui data buku (termasuk edisi dan stok)
    function updateBook($id, $data)
    {
        return $this->db->execute(
            "UPDATE books SET title = ?, author = ?, publisher = ?, edition = ?, stock = ? WHERE id = ?",
            "ssssii",
            [$data['title'], $data['author'], $data['publisher'], $data['edition'], $data['stock'], $id]
        );
    }

    // DELETE: hapus buku berdasarkan id
    function deleteBook($id)
    {
        return $this->db->execute("DELETE FROM books WHERE id = ?", "i", [$id]);
    }
}
