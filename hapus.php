<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM TabelMahasiswa WHERE id=$id");
header("Location: index.php");
?>
