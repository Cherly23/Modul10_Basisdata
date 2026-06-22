<?php
$conn = mysqli_connect("localhost", "root", "", "db_kampus");
if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
echo "Koneksi Berhasil<br/>";

$nim = "202457023";
$nama = "Cherly Ulwiyah";
$alamat = "Sombron";
$telp = "085850329872";

// AMANKAN DATA DARI TANDA PETIK (Mencegah SQL Syntax Error & SQL Injection)
$nim_aman = mysqli_real_escape_string($conn, $nim);
$nama_aman = mysqli_real_escape_string($conn, $nama);
$alamat_aman = mysqli_real_escape_string($conn, $alamat);
$telp_aman = mysqli_real_escape_string($conn, $telp);

// cek nim sdh di database atau blm (Gunakan variabel yang sudah aman)
$cek_query = "SELECT nim FROM mahasiswa WHERE nim = '$nim_aman'";
$cek_hasil = mysqli_query($conn, $cek_query);

if (mysqli_num_rows($cek_hasil) > 0) {
    echo "Data dengan NIM $nim sudah ada, tidak bisa menambahkan data duplikat.<br/>";
} else {
    // jika tdk ada lakukan insert (Gunakan variabel yang sudah aman)
    $sql = "INSERT INTO mahasiswa (nim, nama, alamat, telp) VALUES ('$nim_aman', '$nama_aman', '$alamat_aman', '$telp_aman')";

    if (mysqli_query($conn, $sql)) {
        echo "Data Berhasil Disimpan! <br/>";
        echo "NIM : $nim <br/>";
        echo "Nama : $nama <br/>";
        echo "Alamat : $alamat <br/>";
        echo "Telp : $telp <br/>";
    } else {
        echo "Data GAGAL Disimpan : ". mysqli_error($conn) . "<br/>";
    }
}

// Tutup koneksi database
mysqli_close($conn);
?>