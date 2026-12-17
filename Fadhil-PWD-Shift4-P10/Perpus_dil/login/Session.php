
<?php

// Menghubungkan file database.php untuk menggunakan konfigurasi database.
require_once __DIR__ . "/../model/database.php";

// Membuat class Session untuk menangani sesi login dan logout pengguna.
class Session
{
    // Menyimpan koneksi ke database MySQL.
    public $mysqli;

    // Menyimpan nama pengguna yang sedang login.
    public $login_gmail;

    // Constructor yang dijalankan otomatis ketika objek Session dibuat.
    function __construct()
    {
        // Memeriksa apakah sesi PHP belum dimulai.
        if (session_status() === PHP_SESSION_NONE) {

            // Memulai sesi agar data session dapat digunakan.
            session_start();
        }

        // Membuat koneksi ke database menggunakan konfigurasi yang tersedia.
        $this->mysqli = new mysqli(
            DB_HOST, 
            DB_USER, 
            DB_PASS,
            DB_NAME 
        );

        // Memeriksa apakah pengguna memiliki sesi login yang valid.
        $this->check_session();

        // Memeriksa apakah pengguna melakukan proses logout.
        $this->logout();
    }

    // Method untuk memeriksa status sesi login pengguna.
    function check_session()
    {
        // Memeriksa apakah session gmail belum tersedia.
        if (!isset($_SESSION['gmail'])) {

            // Mengarahkan pengguna ke halaman login jika belum login.
            header("Location: LoginForm.php");

            // Menghentikan eksekusi program setelah redirect.
            exit;
        }

        // Mengambil gmail pengguna dari data session.
        $gmail_check = $_SESSION['gmail'];

        // Membuat query untuk mengambil nama pengguna berdasarkan gmail.
        $sql = "SELECT gmail FROM pengguna WHERE gmail = ?";

        // Menyiapkan query agar parameter dapat diikat dengan aman.
        $query = $this->mysqli->prepare($sql);

        // Mengikat nilai gmail ke parameter query bertipe string.
        $query->bind_param("s", $gmail_check);

        // Menjalankan query untuk mencari data pengguna.
        $query->execute();

        // Mengambil hasil query dari database.
        $result = $query->get_result();

        // Mengambil satu baris data pengguna dalam bentuk array.
        $row = $result->fetch_assoc();

        // Memeriksa apakah data pengguna tidak ditemukan di database.
        if (!$row) {

            // Menghapus seluruh data sesi pengguna.
            session_destroy();

            // Mengarahkan pengguna kembali ke halaman login.
            header("Location: loginForm.php");

            // Menghentikan eksekusi program setelah redirect.
            exit;
        }

        // Menyimpan nama pengguna dari database ke property login_user.
        $this->login_gmail = $row['gmail'];
    }

    // Method untuk menangani proses logout pengguna.
    function logout()
    {
        // Memeriksa apakah tombol logout dikirim melalui form POST.
        if (isset($_POST['logout'])) {

            // Menghapus seluruh data yang tersimpan dalam session.
            $_SESSION = [];

            // Mengakhiri sesi login pengguna.
            session_destroy();

            // Mengarahkan pengguna ke halaman login setelah logout.
            header("Location: login/loginForm.php");

            // Menghentikan eksekusi program setelah redirect.
            exit;
        }
    }
}

?>
