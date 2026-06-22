<?php
$conn = mysqli_connect('localhost', 'root', '', 'db_kampus');
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
    echo "Koneksi Berhasil <br/>";
}

// Data yang mau diupdate dimasukkan ke variabel dulu
$nim = "20245720102024";
$nama = "Cherly Ma'rifatul Ulyah";
$telp = "085850329872";
$alamat = "sombron";

// AMANKAN DATA DARI TANDA PETIK (Sangat Penting agar tidak Syntax Error!)
$nim_aman = mysqli_real_escape_string($conn, $nim);
$nama_aman = mysqli_real_escape_string($conn, $nama);
$telp_aman = mysqli_real_escape_string($conn, $telp);
$alamat_aman = mysqli_real_escape_string($conn, $alamat);

// Gunakan variabel yang sudah aman di dalam query SQL
$sql = "UPDATE mahasiswa SET 
        nama = '$nama_aman', 
        telp = '$telp_aman', 
        alamat = '$alamat_aman' 
        WHERE nim = '$nim_aman'";

$update = mysqli_query($conn, $sql);

if ($update) {
    echo "Data berhasil diupdate <br/>";
    echo "NIM : $nim <br/>";
    echo "Nama Baru : $nama <br/>";
} else {
    echo "Data gagal diupdate : " . mysqli_error($conn) . "<br/>";
}

// Tutup koneksi (kebiasaan yang baik)
mysqli_close($conn);
?>