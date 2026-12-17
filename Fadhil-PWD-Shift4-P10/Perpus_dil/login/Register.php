
<?php

require_once __DIR__ . "/../model/database.php";

// Membuat class Register untuk menangani proses registrasi pengguna.
class Register
{
    public $mysqli;


    function __construct()
    {
        // Membuat koneksi ke database menggunakan konfigurasi yang tersedia.
        $this->mysqli = new mysqli(
            DB_HOST, 
            DB_USER, 
            DB_PASS, 
            DB_NAME 
        );
    }

    function register()
    {
        // Mengambil data gmail dari form registrasi.
        $gmail = $_POST['gmail'];

        // Mengambil data password dari form registrasi.
        $pass = $_POST['password'];

        // Memeriksa apakah gmail, password
        if (empty($gmail) || empty($pass)) {

            // Menampilkan pesan jika ada data yang belum diisi.
            echo "<script>alert('Data tidak boleh kosong');</script>";

            // Menghentikan proses registrasi.
            return;
        }

        // Membuat query untuk memeriksa apakah gmail sudah terdaftar.
        $sql = "SELECT gmail FROM pengguna WHERE gmail = ?";

        // Menyiapkan query agar parameter dapat diikat dengan aman.
        $query = $this->mysqli->prepare($sql);

        // Mengikat nilai gmail ke parameter query bertipe string.
        $query->bind_param("s", $gmail);

        // Menjalankan query untuk memeriksa gmail.
        $query->execute();

        // Mengambil hasil query pemeriksaan gmail.
        $result = $query->get_result();

        // Memeriksa apakah gmail sudah ditemukan di database.
        if ($result->num_rows > 0) {

            // Menampilkan pesan jika gmail sudah digunakan.
            echo "<script>alert('Gmail sudah tersedia');</script>";

        } else {

            // Mengenkripsi password menggunakan algoritma hashing bawaan PHP.
            $pass = password_hash($pass, PASSWORD_DEFAULT);

            // Membuat query untuk menyimpan data pengguna baru.
            $sql = "INSERT INTO pengguna (gmail, password)
                    VALUES (?, ?)";

            // Menyiapkan query INSERT agar parameter dapat diikat.
            $query = $this->mysqli->prepare($sql);

            // Mengikat gmail, password hasil hashing ke query.
            $query->bind_param("ss", $gmail, $pass);

            // Menjalankan query untuk menyimpan data pengguna.
            if ($query->execute()) {

                // Menampilkan pesan berhasil dan mengarahkan pengguna ke halaman login.
                echo "<script>
                alert('Register Berhasil');
                window.location.href = 'LoginForm.php';
                </script>";

                // Menghentikan eksekusi setelah registrasi berhasil.
                exit;

            } else {

                // Menampilkan pesan jika penyimpanan data registrasi gagal.
                echo "<script>alert('Register gagal');</script>";
            }
        }
    }
}

?>
