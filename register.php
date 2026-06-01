<?php

include 'config/koneksi.php';

if(isset($_POST['register'])){

    if(!databaseTerhubung()){
        echo "
        <script>
            alert('Database belum terhubung. Aktifkan MySQL di XAMPP.');
        </script>
        ";
    }else{

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn,
    "INSERT INTO users(nama,email,password,alamat)
    VALUES('$nama','$email','$password','$alamat')");

    echo "
    <script>
        alert('Register Berhasil');
        window.location='login.php';
    </script>
    ";

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<section class="login-page">

    <div class="login-container">

        <div class="card login-card">

            <h1 class="title">
                Register
            </h1>

            <p class="subtitle">
                Buat akun baru Depot Olivia
            </p>

            <?php if(!databaseTerhubung()){ ?>
                <p class="subtitle" style="color:#b45309;">
                    Database belum terhubung. Aktifkan MySQL di XAMPP.
                </p>
            <?php } ?>

            <form method="POST">

                <input type="text"
                       name="nama"
                       placeholder="Nama Lengkap"
                       class="form-control"
                       required>

                <br>

                <input type="email"
                       name="email"
                       placeholder="Masukkan Email"
                       class="form-control"
                       required>

                <br>

                <input type="password"
                       name="password"
                       placeholder="Masukkan Password"
                       class="form-control"
                       required>

                <br>

                <textarea
                    name="alamat"
                    class="form-control"
                    placeholder="Masukkan Alamat"
                    style="height:100px; padding-top:15px;"
                    required></textarea>

                <br>

                <button type="submit"
                        name="register"
                        class="btn">
                    Daftar
                </button>

            </form>

            <p class="register-text">

                Sudah punya akun?

                <a href="login.php">
                    Login
                </a>

            </p>

        </div>

    </div>

</section>

</body>
</html>
