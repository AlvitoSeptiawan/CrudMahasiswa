<?php include 'koneksi.php'; ?>
<?php
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM TabelMahasiswa WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit Data Mahasiswa</h2>
<form method="POST" enctype="multipart/form-data">
    Nama: <input type="text" name="nama" value="<?= $row['nama'] ?>" required><br>
    NPM: <input type="text" name="npm" value="<?= $row['NPM'] ?>" required><br>
    Jurusan: <input type="text" name="jurusan" value="<?= $row['jurusan'] ?>" required><br>
    Foto: <input type="file" name="foto"><br>
    <img src="uploads/<?= $row['foto'] ?>" width="50"><br>
    <input type="submit" name="submit" value="Update">
</form>
<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $npm = $_POST['npm'];
    $jurusan = $_POST['jurusan'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    if ($foto != '') {
        move_uploaded_file($tmp, "uploads/".$foto);
        mysqli_query($conn, "UPDATE TabelMahasiswa SET nama='$nama', NPM='$npm', jurusan='$jurusan', foto='$foto' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE TabelMahasiswa SET nama='$nama', NPM='$npm', jurusan='$jurusan' WHERE id=$id");
    }
    header("Location: index.php");
}
?>
</body>
</html>
