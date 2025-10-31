<?php
// koneksi.php
$host = 'localhost';
$user = 'root';
$pass = ''; // tidak ada password
$dbname = 'db_xirpl1_19_1';

$mysqli = new mysqli($host, $user, $pass, $dbname);

if ($mysqli->connect_error) {
    die('Koneksi gagal: ' . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>
