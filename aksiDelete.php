<?php
session_start();
include('koneksi.php');
$id = $_GET['id'];

$sql = "DELETE FROM user where id_user='$id'";
$query = mysqli_query($conn, $sql);
if (!$query) {
    $_SESSION['pesan'] = "Data Gagal disimpan";
} else {
    $_SESSION['pesan'] = "Data Berhasil disimpan";
}
header("location: tampil_user.php");
?>