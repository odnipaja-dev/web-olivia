<?php

mysqli_report(MYSQLI_REPORT_OFF);
ini_set('default_socket_timeout', 2);
ini_set('mysqlnd.net_read_timeout', 2);

$conn = mysqli_init();

if($conn){
    mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 2);
    mysqli_options($conn, MYSQLI_OPT_READ_TIMEOUT, 2);

    $connected = @mysqli_real_connect(
        $conn,
        "127.0.0.1",
        "root",
        "",
        "db_depot_olivia"
    );

    if(!$connected){
        $conn = false;
    }
}

$db_error = "";

if(!$conn){
    $db_error = "Database belum terhubung. Pastikan MySQL di XAMPP sudah aktif.";
}

if(!function_exists('databaseTerhubung')){
    function databaseTerhubung()
    {
        global $conn;
        return $conn instanceof mysqli;
    }
}

if(!function_exists('tampilkanPesanDatabase')){
    function tampilkanPesanDatabase()
    {
        global $db_error;
        echo '<div style="max-width:900px;margin:40px auto;padding:18px 22px;border:1px solid #facc15;background:#fffbeb;color:#92400e;border-radius:8px;font-family:Arial,sans-serif;">';
        echo '<strong>Koneksi database gagal.</strong><br>';
        echo htmlspecialchars($db_error ?: 'Aktifkan MySQL di XAMPP lalu refresh halaman.');
        echo '</div>';
    }
}

?>
