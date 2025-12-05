<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Tambah Data Mahasiswa</h2>
<form method="POST" enctype="multipart/form-data">
    Nama: <input type="text" name="nama" required><br>
    NPM: <input type="text" name="npm" required><br>
    Jurusan: <input type="text" name="jurusan" required><br>
    Foto: <input type="file" name="foto"><br>
    <input type="submit" name="submit" value="Simpan">
</form>
<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $npm = $_POST['npm'];
    $jurusan = $_POST['jurusan'];

    // Validasi NPM unik
    $cek = mysqli_query($conn, "SELECT * FROM TabelMahasiswa WHERE NPM='$npm'");
    if (mysqli_num_rows($cek) > 0) {
        echo "NPM sudah terdaftar!";
    } else {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        if ($foto != '') {
            move_uploaded_file($tmp, "uploads/".$foto);
        }
        mysqli_query($conn, "INSERT INTO TabelMahasiswa (nama, NPM, jurusan, foto) VALUES ('$nama','$npm','$jurusan','$foto')");
        header("Location: index.php");
    }
}
?>
</body>
</html>
