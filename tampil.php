<?php
$conn = mysqli_connect('localhost', 'root', '', 'db_kampus');
if (!$conn) {
    echo("Koneksi gagal: " . mysqli_connect_error());
} else {
    echo "Koneksi Berhasil <br/>";
}

mysqli_select_db($conn, 'db_kampus');
$sql = "SELECT nim, nama, alamat, telp FROM mahasiswa;";
$tampil = mysqli_query($conn, $sql);

while ($data = mysqli_fetch_array($tampil)) {
    echo "NIM : " . $data['nim'] . "<br/>";
    echo "Nama : " . $data['nama'] . "<br/>";
    echo "Alamat : " . $data['alamat'] . "<br/>";
    echo "Telp : " . $data['telp'] . "<br/><hr/>";
    echo "<br/>";
}

?>

