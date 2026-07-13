<?php
// Seed 5 nama teman ke tabel mahasiswa
$conn = mysqli_connect("localhost", "root", "", "db_kampus");
if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

$teman = [
    ['nim' => 'T001', 'nama' => 'Ani',   'alamat' => '-', 'telp' => '-'],
    ['nim' => 'T002', 'nama' => 'Budi',  'alamat' => '-', 'telp' => '-'],
    ['nim' => 'T003', 'nama' => 'Siti',  'alamat' => '-', 'telp' => '-'],
    ['nim' => 'T004', 'nama' => 'Doni',  'alamat' => '-', 'telp' => '-'],
    ['nim' => 'T005', 'nama' => 'Rina',  'alamat' => '-', 'telp' => '-'],
];

foreach ($teman as $t) {
    $nim = mysqli_real_escape_string($conn, $t['nim']);
    $nama = mysqli_real_escape_string($conn, $t['nama']);
    $alamat = mysqli_real_escape_string($conn, $t['alamat']);
    $telp = mysqli_real_escape_string($conn, $t['telp']);

    $cek = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim='$nim'");
    if ($cek && mysqli_num_rows($cek) > 0) {
        continue; // jangan duplikasi
    }

    $sql = "INSERT INTO mahasiswa (nim, nama, alamat, telp) VALUES ('$nim', '$nama', '$alamat', '$telp')";
    mysqli_query($conn, $sql);
}

echo "Seed 5 nama teman selesai.";

mysqli_close($conn);
?>

