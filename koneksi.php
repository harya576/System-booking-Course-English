<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "db_booking_kursus";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>