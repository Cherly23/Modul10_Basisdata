<?php
session_start();
include('koneksi.php');
$id = $_POST['id_user'];
$username = $_POST['username'];
$password = $_POST['password'];

$sql = "UPDATE user set
         username ='$username', 
         password ='$password' 
         where id_user ='$id'";
$query = mysqli_query($conn, $sql);
if (!$query) {
    $_SESSION['pesan'] = "Data Gagal disimpan";
} else {
    $_SESSION['pesan'] = "Data Berhasil disimpan";
}
header("location: tampil_user.php");
?>