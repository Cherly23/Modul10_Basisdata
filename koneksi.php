<?php
// Koneksi ke SQL
$cnn = mysqli_connect("localhost", "root", "");
if (!$cnn) {
    echo "Koneksi Gagal ";
} else {
    echo "Koneksi Berhasil ";
}
?>