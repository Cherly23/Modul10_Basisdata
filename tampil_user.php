<?php
session_start();
if (isset($_SESSION['pesan'])) {
    echo $_SESSION['pesan'];

    unset($_SESSION['pesan']);
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Docoment</title>
</head>

<body>
    <h2>Data User</h2>
    <a href="tambah_data.php">Tambah Data</a>
    <table border="1">
        <tr>
            <td>id_user</td>
            <td>username</td>
            <td>password</td>
            <td>aksi</td>
        </tr>
        <?php
        include("koneksi.php");
        /** @var mysqli $conn */
        $sql = "SELECT * from user";
        $query = mysqli_query($conn, $sql);
        while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?= $data['id_user'] ?></td>
                <td><?= $data['username'] ?></td>
                <td><?= $data['password'] ?></td>
                <td>delete | edit </td>
            </tr>
        <?php } ?>

    </table>
</body>

</html>