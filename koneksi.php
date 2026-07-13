<?php
$conn = mysqli_connect('localhost', 'root', '', 'Prak_web');
if (!$conn) {
    die("koneksi gagal" . mysqli_connect_error());
}
?>