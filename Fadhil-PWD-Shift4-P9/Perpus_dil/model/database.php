<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'perpustakaan_tugasp9web');

class Database
{
    protected $mysqli;

    function __construct()
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->mysqli->connect_errno) {
            die("Koneksi gagal: " . $this->mysqli->connect_error);
        }
    }

    // Menjalankan SELECT dan mengembalikan seluruh baris sebagai array
    // $types: tipe parameter ("i" = integer, "s" = string), contoh "is"
    // $params: nilai yang disisipkan ke tanda tanya (?) pada query
    function select($sql, $types = "", $params = [])
    {
        $stmt = $this->prepare($sql, $types, $params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Menjalankan INSERT, UPDATE, atau DELETE. Mengembalikan true jika berhasil
    function execute($sql, $types = "", $params = [])
    {
        $stmt = $this->prepare($sql, $types, $params);
        return $stmt->execute();
    }

    // Prepared statement: nilai dikirim terpisah dari query sehingga aman dari SQL injection
    protected function prepare($sql, $types, $params)
    {
        $stmt = $this->mysqli->prepare($sql);

        if (!$stmt) {
            die("Query gagal: " . $this->mysqli->error);
        }
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        return $stmt;
    }
}
