<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    include('koneksi.php');
    $id=$_GET['id'];
    mysqli_select_db($conn,"Prak_web");
    $sql="SELECT * from user where id_user='$id'";
    $query=mysqli_query($conn, $sql);
    $result=mysqli_fetch_array($query);
    ?>
    <h2>Edit Data</h2>
    <form action="aksiEdit.php" method="post">
        id : <input type="hidden" name="id_user" value="<?= $result['id_user'] ?>"><?= $result['id_user'] ?><br><br>
        username : <input type="text" name="username" value="<?= $result['username'] ?>"><br><br>
        password : <input type="text" name="password" value="<?= $result['password'] ?>"><br><br>
        <input type="submit" value="simpan">
    </form>
</body>

</html>