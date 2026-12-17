<?php

// Menghubungkan file Register.php yang berisi class Register.
require_once "Register.php";

// Memeriksa apakah halaman menerima data menggunakan metode POST.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Membuat objek dari class Register.
    $reg = new Register();

    // Memanggil method register() untuk memproses data registrasi.
    $reg->register();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Register</title>
    <style>
        *{
            box-sizing: border-box;
        }
        body{
            font-family: Arial, Helvetica, sans-serif;
            background-color: #e6f0db;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: black;
        }
        .container{
            width: 100%;
            max-width: 450px;
            background-color: white;
            border: 1px solid #7f817d;
            border-radius: 8px;
            padding: 30px;
        }   
        .keterangan{
            color: #7f817d;
        }
        .form-grup {
            margin-bottom: 20px;
        }
         input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        input:focus {
            outline: none;
            border-color: #777;
        }
        button{
            width: 50%;
            padding: 10px 10px;
            border-radius: 8px;
            background-color: #adddcf;
            cursor: pointer;
            margin-bottom: 15px;
        }
        .link{
            color: #7f817d ;
        }           
        .link a{
            text-decoration: none;
            color: black;
        }
        .link a:hover{
            text-decoration: underline;
            color: #41a98a;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="judul">Register Akun</h1>
        <p class="keterangan">Buat akun baru untuk mengakses web perpustakaan aku</p>
        <form action="" method="post">
            <div class="form-grup">
                <label for="gmail">Gmail</label>
                <input type="email" id="gmail" name="gmail" placeholder="Masukan Email Anda" required>
            </div>
            <div class="form-grup">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukan Password" required>
            </div>
            <button type="submit" name="register">Buat Akun</button>
        </form>

        
        <p class="link">Sudah punya akun?<a href="LoginForm.php"> Login</a></p>
    </div>
</body>
</html>