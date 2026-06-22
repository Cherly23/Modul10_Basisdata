<?php
$conn = mysqli_connect('localhost', 'root', '', 'db_kampus');
if (!$conn) {
    echo "Koneksi Gagal: " . mysqli_connect_error();
} else {
    echo "Koneksi Berhasil <br/>";
}

mysqli_select_db($conn, 'db_kampus');
$sql = "DELETE FROM mahasiswa WHERE nim='20245723'";
$hapus = mysqli_query($conn, $sql);
if ($hapus) {
    echo "Data berhasil dihapus!";
} else {
    echo "Data gagal dihapus: " . mysqli_error($conn);
} 