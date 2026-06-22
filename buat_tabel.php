<?php
$dbname = 'db_kampus';
$host = 'localhost';
$password = '';
$username = 'root';

// Koneksi ke SQL
$conn = mysqli_connect($host, $username, $password, $dbname);
if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
// Buat Tabel
$sql = "CREATE TABLE IF NOT EXISTS mahasiswa (
     nim VARCHAR(20) NOT NULL, 
     nama VARCHAR(50) NULL,
     alamat VARCHAR(50) NULL,
     telp VARCHAR(15) NULL,
     constraint pk_datasiswa primary key(nim)
)";

if (mysqli_query($conn, $sql)) {
    echo "Tabel berhasil dibuat";
} else {
    echo "Tabel gagal dibuat : " . mysqli_error($conn);
}
mysqli_close($conn);
?>