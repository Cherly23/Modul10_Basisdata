<?php
session_start();
include('koneksi_db.php');
$id = $_POST['id_user'];
$username = $_POST['username'];
$password = $_POST['password'];

$sql = "INSERT INTO user(id_user, username, password)
        VALUES ('$id', '$username', '$password')";
$query = mysqli_query($conn, $sql);
if (!$query) {
    $_SESSION['pesan'] = "Data Gagal disimpan";
} else {
    $_SESSION['pesan'] = "Data Berhasil disimpan";
}
header("location: tampil_user.php");