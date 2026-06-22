<?php
$conn = mysqli_connect('localhost', 'root', '');
if (!$conn) {
    echo "koneksi gagal";
}
$sql = "CREATE DATABASE IF NOT EXISTS db_kampus";
if (mysqli_query($conn, $sql)) {
    echo "Database berhasil dibuat";
} else {
    echo "Gagal membuat database : " . mysqli_error($conn);
}
mysqli_close($conn);
?>