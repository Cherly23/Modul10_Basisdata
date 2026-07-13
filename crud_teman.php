<?php
session_start();
include('koneksi_db.php');

// fallback: koneksi_db.php hanya membuat database, jadi kita buat koneksi DB langsung
$conn = mysqli_connect("localhost", "root", "", "db_kampus");
if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');


// Pastikan tabel mahasiswa ada
$sql_create = "CREATE TABLE IF NOT EXISTS mahasiswa (
    nim VARCHAR(20) NOT NULL,
    nama VARCHAR(50) NULL,
    alamat VARCHAR(50) NULL,
    telp VARCHAR(15) NULL,
    constraint pk_datasiswa primary key(nim)
)";
mysqli_query($conn, $sql_create);

$mode = $_GET['mode'] ?? 'list';

if ($mode === 'create') {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8" />
        <title>CRUD Teman - Tambah</title>
    </head>
    <body>
        <h2>Tambah Nama Teman</h2>
        <a href="crud_teman.php">Kembali</a>
        <form method="post" action="crud_teman.php?mode=store">
            <div>
                <label>NIM (ID)</label><br/>
                <input type="text" name="nim" required />
            </div>
            <div>
                <label>Nama</label><br/>
                <input type="text" name="nama" required />
            </div>
            <button type="submit">Simpan</button>
        </form>
    </body>
    </html>
    <?php
    mysqli_close($conn);
    exit;
}

if ($mode === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = mysqli_real_escape_string($conn, $_POST['nim'] ?? '');
    $nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');

    if ($nim === '' || $nama === '') {
        $_SESSION['pesan'] = 'NIM dan Nama wajib diisi.';
        header('Location: crud_teman.php');
        exit;
    }

    $cek = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim='$nim'");
    if ($cek && mysqli_num_rows($cek) > 0) {
        $_SESSION['pesan'] = "NIM $nim sudah ada.";
        header('Location: crud_teman.php');
        exit;
    }

    $alamat = '-';
    $telp = '-';

    $sql = "INSERT INTO mahasiswa (nim, nama, alamat, telp) VALUES ('$nim', '$nama', '$alamat', '$telp')";
    mysqli_query($conn, $sql);

    $_SESSION['pesan'] = 'Data berhasil disimpan.';
    header('Location: crud_teman.php');
    exit;
}

if ($mode === 'edit') {
    $nim = $_GET['nim'] ?? '';
    $nim = mysqli_real_escape_string($conn, $nim);

    $q = mysqli_query($conn, "SELECT nim, nama FROM mahasiswa WHERE nim='$nim' LIMIT 1");
    $data = mysqli_fetch_assoc($q);

    if (!$data) {
        $_SESSION['pesan'] = 'Data tidak ditemukan.';
        header('Location: crud_teman.php');
        exit;
    }

    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8" />
        <title>CRUD Teman - Edit</title>
    </head>
    <body>
        <h2>Edit Nama Teman</h2>
        <a href="crud_teman.php">Kembali</a><br><br>
        <form method="post" action="crud_teman.php?mode=update">
            <input type="hidden" name="nim" value="<?= htmlspecialchars($data['nim']) ?>" />
            <div>
                <p> <label> Nama : </label><br/> </p>
                <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required />
            </div>
            <br><button type="submit">Update</button>
        </form>
    </body>
    </html>
    <?php
    mysqli_close($conn);
    exit;
}

if ($mode === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = mysqli_real_escape_string($conn, $_POST['nim'] ?? '');
    $nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');

    $sql = "UPDATE mahasiswa SET nama='$nama' WHERE nim='$nim'";
    mysqli_query($conn, $sql);

    $_SESSION['pesan'] = 'Data berhasil diupdate.';
    header('Location: crud_teman.php');
    exit;
}

if ($mode === 'delete') {
    $nim = mysqli_real_escape_string($conn, $_GET['nim'] ?? '');
    if ($nim !== '') {
        mysqli_query($conn, "DELETE FROM mahasiswa WHERE nim='$nim'");
    }
    $_SESSION['pesan'] = 'Data berhasil dihapus.';
    header('Location: crud_teman.php');
    exit;
}

// mode list
$pesan = $_SESSION['pesan'] ?? null;
unset($_SESSION['pesan']);

$q = mysqli_query($conn, "SELECT nim, nama FROM mahasiswa ORDER BY nama ASC LIMIT 5");
$items = [];
while ($row = mysqli_fetch_assoc($q)) {
    $items[] = $row;
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>CRUD Teman Kelas</title>
</head>
<body>
    <h2>CRUD Sederhana</h2>

    <?php if ($pesan): ?>
        <p style="color: green; font-weight: bold;"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <p>
        <a href="crud_teman.php?mode=create">Tambah Nama</a>
    </p>


    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>nim (ID)</th>
            <th>nama</th>
            <th>aksi</th>
        </tr>
        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= htmlspecialchars($it['nim']) ?></td>
                <td><?= htmlspecialchars($it['nama']) ?></td>
                <td>
                    <a href="crud_teman.php?mode=edit&nim=<?= urlencode($it['nim']) ?>">edit</a>
                    |
                    <a href="crud_teman.php?mode=delete&nim=<?= urlencode($it['nim']) ?>" onclick="return confirm('Hapus?')">delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (count($items) === 0): ?>
            <tr><td colspan="3">Belum ada data.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
<?php
mysqli_close($conn);
?>

